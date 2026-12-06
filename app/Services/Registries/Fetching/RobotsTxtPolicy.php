<?php

declare(strict_types=1);

namespace App\Services\Registries\Fetching;

use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Sleep;

/**
 * Reads and caches each host's robots.txt. As RFC 9309 requires, a missing file (4xx)
 * allows everything and an unreachable one (5xx or no connection) disallows everything;
 * the second case is retried with backoff, then cached briefly so the host is asked again soon.
 */
final readonly class RobotsTxtPolicy
{
    private const int UNREACHABLE_TTL_SECONDS = 3600;

    /**
     * @param  array{times: int, sleep_ms: int, max_sleep_ms: int}  $retry
     * @param  string|bool  $verify  certificate bundle (RegistryTrustBundle), or true for the default
     */
    public function __construct(
        private HttpFactory $http,
        private Cache $cache,
        private string $userAgent,
        private int $cacheHours,
        private int $timeoutSeconds,
        private array $retry = ['times' => 1, 'sleep_ms' => 0, 'max_sleep_ms' => 0],
        private string|bool $verify = true,
    ) {}

    public function allows(string $url): bool
    {
        $path = (parse_url($url, PHP_URL_PATH) ?: '/').(($query = parse_url($url, PHP_URL_QUERY)) ? '?'.$query : '');

        return $this->rules($url)->allows($this->userAgent, $path);
    }

    /** Crawl-delay for this client in milliseconds, if the host sets one. */
    public function crawlDelayMs(string $url): ?int
    {
        $delay = $this->rules($url)->crawlDelay($this->userAgent);

        return $delay !== null ? (int) round($delay * 1000) : null;
    }

    /**
     * Whether the host's robots.txt could be read (or was missing). When it could not,
     * allows() refuses every URL of the host: a temporary condition, not the host's rules.
     */
    public function reachable(string $url): bool
    {
        return $this->entry($url)['reachable'];
    }

    /** Why the host's robots.txt could not be read ("HTTP 503", a connection error), if it could not. */
    public function unreachableReason(string $url): ?string
    {
        return $this->entry($url)['reason'];
    }

    private function rules(string $url): RobotsTxt
    {
        $entry = $this->entry($url);

        return $entry['reachable'] ? RobotsTxt::parse($entry['content']) : RobotsTxt::disallowAll();
    }

    /**
     * @return array{reachable: bool, content: string, reason: string|null}
     */
    private function entry(string $url): array
    {
        $origin = parse_url($url, PHP_URL_SCHEME).'://'.parse_url($url, PHP_URL_HOST)
            .(($port = parse_url($url, PHP_URL_PORT)) ? ':'.$port : '');
        $key = 'robots-txt:'.sha1($origin);
        $cached = $this->cache->get($key);

        if (is_array($cached) && is_bool($cached['reachable'] ?? null) && is_string($cached['content'] ?? null)) {
            $reason = $cached['reason'] ?? null;

            return ['reachable' => $cached['reachable'], 'content' => $cached['content'], 'reason' => is_string($reason) ? $reason : null];
        }

        [$reachable, $content, $reason] = $this->fetch($origin.'/robots.txt');
        $entry = ['reachable' => $reachable, 'content' => $content, 'reason' => $reason];
        $this->cache->put($key, $entry, $reachable ? $this->cacheHours * 3600 : self::UNREACHABLE_TTL_SECONDS);

        return $entry;
    }

    /**
     * Retries a server error or a failed connection like any other registry request.
     *
     * @return array{bool, string, string|null} whether the host answered, the rules ('' allows everything)
     *                                          and, when it did not answer, why
     */
    private function fetch(string $robotsUrl): array
    {
        $times = max(1, $this->retry['times']);

        for ($attempt = 1; ; $attempt++) {
            try {
                $response = $this->http->withOptions(['verify' => $this->verify])->withUserAgent($this->userAgent)->timeout($this->timeoutSeconds)->get($robotsUrl);

                if ($response->successful()) {
                    return [true, mb_substr($response->body(), 0, 500_000), null];
                }

                if ($response->status() < 500) {
                    return [true, '', null];
                }

                $reason = "HTTP {$response->status()}";
            } catch (ConnectionException $exception) {
                $reason = 'no connection: '.str_replace($robotsUrl, 'robots.txt', $exception->getMessage());
            }

            if ($attempt >= $times) {
                return [false, '', $reason];
            }

            Sleep::for(min($this->retry['sleep_ms'] * (2 ** ($attempt - 1)), $this->retry['max_sleep_ms']))->milliseconds();
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Registries\Fetching;

use App\Enums\AccessMethod;
use App\Exceptions\RegistryAccessRefused;
use App\Exceptions\RegistryRequestFailed;
use App\Models\RegistryPage;
use App\Services\Registries\RegistrySource;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Sleep;

/**
 * Polite HTTP access shared by every registry importer:
 *
 * - an identified user agent with a contact address for the registry's operators;
 * - requests refused when the source's legal review does not allow automated access, and,
 *   for downloads and web pages, when robots.txt disallows the URL;
 * - one request at a time per registry (a cache lock) and a minimum interval between
 *   requests (the larger of the configured one, the source's own and robots.txt Crawl-delay);
 * - bounded retries with exponential backoff for connection failures, HTTP 429 and 5xx,
 *   honouring Retry-After up to a maximum;
 * - conditional requests (If-None-Match / If-Modified-Since) and a stored copy of every
 *   body, so an unchanged page is not downloaded again and a parser fix can replay the
 *   stored pages (replayFromCache) without any request;
 * - HTTP 401/403 and captcha pages end the run: they are never retried or worked around.
 */
final class RegistryFetcher
{
    private bool $replay = false;

    private bool $persistResponses = true;

    /** @var array<string, array{status_code: ?int, content_type: ?string}> */
    private array $lastResponses = [];

    /**
     * @param  array{times: int, sleep_ms: int, max_sleep_ms: int}  $retry
     * @param  string|bool  $verify  certificate bundle (RegistryTrustBundle), or true for the default
     */
    public function __construct(
        private readonly HttpFactory $http,
        private readonly Cache $cache,
        private readonly RobotsTxtPolicy $robots,
        private readonly RawPageStore $store,
        private readonly string $userAgent,
        private readonly ?string $contact,
        private readonly int $minIntervalMs,
        private readonly int $timeoutSeconds,
        private readonly array $retry,
        private readonly string|bool $verify = true,
    ) {}

    /** Serve every request from stored copies, without network access. */
    public function replayFromCache(bool $replay = true): void
    {
        $this->replay = $replay;
    }

    public function isReplaying(): bool
    {
        return $this->replay;
    }

    /** The user agent sent to registries, including the contact address when configured. */
    public function userAgent(): string
    {
        return $this->contact !== null && $this->contact !== '' ? "{$this->userAgent} (+{$this->contact})" : $this->userAgent;
    }

    /**
     * @param  array<string, scalar|null>  $query
     * @param  array<string, string>  $headers
     * @param  array<string, string>  $secretQuery  query parameters sent but never stored or logged (API keys
     *                                              of registries that take them in the query string)
     * @param  (\Closure(string): bool)|null  $isComplete  for downloads sent without Content-Length: false for a body
     *                                                     that ended early, which is retried and never stored
     * @param  bool  $decodeContent  false keeps the body as sent when a server labels a compressed file with
     *                               Content-Encoding (UMIN's .csv.gz), so it is not inflated in memory
     *
     * @throws RegistryAccessRefused when the request must not be made
     * @throws RegistryRequestFailed when the registry cannot be read after the allowed retries
     */
    public function get(RegistrySource $source, string $url, array $query = [], array $headers = [], array $secretQuery = [], ?\Closure $isComplete = null, bool $decodeContent = true): FetchedDocument
    {
        return $this->rememberResponse(
            $source->key(),
            $this->request($source, self::withQuery($url, $query), null, $headers, $secretQuery, $isComplete, $decodeContent),
        );
    }

    /**
     * A POST with a JSON body, for search APIs that take one. It follows the same rules as get()
     * without conditional headers; the stored copy is keyed by the URL and the body, so replay works.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, string>  $headers
     *
     * @throws RegistryAccessRefused when the request must not be made
     * @throws RegistryRequestFailed when the registry cannot be read after the allowed retries
     */
    public function post(RegistrySource $source, string $url, array $payload, array $headers = []): FetchedDocument
    {
        return $this->rememberResponse($source->key(), $this->request($source, $url, $payload, $headers, [], null, true));
    }

    /** @return array{status_code: ?int, content_type: ?string}|null */
    public function lastResponse(string $source): ?array
    {
        return $this->lastResponses[$source] ?? null;
    }

    public function forgetLastResponse(string $source): void
    {
        unset($this->lastResponses[$source]);
    }

    /** Run a request without storing or refreshing response bodies or metadata. */
    public function withoutPersistingResponses(callable $callback): mixed
    {
        $previous = $this->persistResponses;
        $this->persistResponses = false;

        try {
            return $callback();
        } finally {
            $this->persistResponses = $previous;
        }
    }

    private function rememberResponse(string $source, FetchedDocument $document): FetchedDocument
    {
        $this->lastResponses[$source] = [
            'status_code' => $document->statusCode,
            'content_type' => $document->contentType,
        ];

        return $document;
    }

    /**
     * @param  array<string, mixed>|null  $payload  JSON body of a POST, or null for a GET
     * @param  array<string, string>  $headers
     * @param  array<string, string>  $secretQuery
     * @param  (\Closure(string): bool)|null  $isComplete
     */
    private function request(RegistrySource $source, string $url, ?array $payload, array $headers, array $secretQuery, ?\Closure $isComplete, bool $decodeContent): FetchedDocument
    {
        $storeKey = $payload === null ? $url : $url.'#'.hash('sha256', json_encode($payload, JSON_THROW_ON_ERROR));
        $stored = $this->persistResponses ? $this->store->find($source->key(), $storeKey) : null;

        if ($this->replay) {
            return $this->fromStore($stored, $url, fromCache: true) ?? throw RegistryRequestFailed::notCached($url);
        }

        $access = $source->access();

        if (! $access->automatedAccessAllowed) {
            throw RegistryAccessRefused::notAllowed($source->name());
        }

        if ($access->method !== AccessMethod::Api && ($this->contact === null || $this->contact === '')) {
            throw RegistryAccessRefused::missingContact();
        }

        if ($access->method->honoursRobotsTxt() && ! $this->robots->allows($url)) {
            throw $this->robots->reachable($url)
                ? RegistryAccessRefused::byRobots($source->name(), $url)
                : RegistryAccessRefused::robotsUnreachable($source->name(), $url, $this->robots->unreachableReason($url));
        }

        $interval = max(
            $this->minIntervalMs,
            $access->minIntervalMs ?? 0,
            $access->method->honoursRobotsTxt() ? ($this->robots->crawlDelayMs($url) ?? 0) : 0,
        );

        $timeout = max($this->timeoutSeconds, $access->timeoutSeconds ?? 0);

        return $this->exclusively(
            $source->key(),
            $timeout,
            fn (): FetchedDocument => $this->send($source, $url, self::withQuery($url, $secretQuery), $storeKey, $payload, $headers, $stored, $interval, $timeout, $isComplete, $decodeContent),
        );
    }

    /**
     * @param  array<string, mixed>|null  $payload
     * @param  array<string, string>  $headers
     * @param  (\Closure(string): bool)|null  $isComplete
     */
    private function send(RegistrySource $source, string $url, string $requestUrl, string $storeKey, ?array $payload, array $headers, ?RegistryPage $stored, int $interval, int $timeout, ?\Closure $isComplete, bool $decodeContent): FetchedDocument
    {
        // A stored copy that ended early (kept before the check existed) must not answer a 304.
        if ($stored !== null && $isComplete !== null && ! $isComplete((string) $this->store->body($stored))) {
            $stored = null;
        }

        $conditional = $payload !== null ? [] : array_filter([
            'If-None-Match' => $stored?->etag,
            'If-Modified-Since' => $stored?->last_modified,
        ]);

        for ($attempt = 1; ; $attempt++) {
            $this->throttle($source->key(), $interval);

            try {
                $response = $this->http
                    ->withOptions(['verify' => $this->verify, 'decode_content' => $decodeContent])
                    ->withUserAgent($this->userAgent())
                    ->withHeaders($headers + $conditional)
                    ->timeout($timeout)
                    ->send($payload === null ? 'GET' : 'POST', $requestUrl, $payload === null ? [] : ['json' => $payload]);
            } catch (ConnectionException $exception) {
                if ($attempt >= $this->retry['times']) {
                    // The message can contain the request URL; keep secret query parameters out of it.
                    throw $requestUrl === $url
                        ? RegistryRequestFailed::fromConnection($exception)
                        : new RegistryRequestFailed('Could not connect to the registry: '.str_replace($requestUrl, $url, $exception->getMessage()));
                }

                $this->backoff($attempt, null);

                continue;
            }

            if ($response->status() === 304 && $stored !== null) {
                if ($this->persistResponses) {
                    $this->store->touch($stored);
                }

                return $this->fromStore($stored, $url, notModified: true) ?? throw RegistryRequestFailed::notCached($url);
            }

            if ($response->status() === 429 || $response->serverError()) {
                if ($attempt >= $this->retry['times']) {
                    throw RegistryRequestFailed::fromStatus($response->status());
                }

                $this->backoff($attempt, $response->header('Retry-After'));

                continue;
            }

            if (in_array($response->status(), [401, 403], true) || self::isChallenge($response)) {
                throw RegistryAccessRefused::byServer($source->name(), $response->status());
            }

            if (! $response->successful()) {
                throw RegistryRequestFailed::fromStatus($response->status());
            }

            // Read the body once: each body() call copies it, and a dump can be tens of MB.
            $body = $response->body();
            $endedEarly = $isComplete !== null && ! $isComplete($body);

            if (self::isCutShort($response, $body, $decodeContent) || $endedEarly) {
                if ($attempt >= $this->retry['times']) {
                    throw $endedEarly
                        ? RegistryRequestFailed::endedEarly(strlen($body))
                        : RegistryRequestFailed::cutShort(strlen($body), (int) $response->header('Content-Length'));
                }

                unset($body);
                $this->backoff($attempt, null);

                continue;
            }

            if ($this->persistResponses) {
                $this->store->put($source->key(), $storeKey, $body, [
                    'status' => $response->status(),
                    'etag' => $response->header('ETag') ?: null,
                    'last_modified' => $response->header('Last-Modified') ?: null,
                    'content_type' => $response->header('Content-Type') ?: null,
                ]);
            }

            return new FetchedDocument(
                $url,
                $body,
                $response->header('Content-Type') ?: null,
                CarbonImmutable::now(),
                statusCode: $response->status(),
            );
        }
    }

    private function fromStore(?RegistryPage $page, string $url, bool $notModified = false, bool $fromCache = false): ?FetchedDocument
    {
        $body = $page !== null ? $this->store->body($page) : null;

        return $body !== null
            ? new FetchedDocument(
                $url,
                $body,
                $page->content_type,
                CarbonImmutable::parse($page->fetched_at),
                $notModified,
                $fromCache,
                $notModified ? 304 : $page->status,
            )
            : null;
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function exclusively(string $source, int $timeout, callable $callback): mixed
    {
        $store = $this->cache->getStore();

        if (! $store instanceof LockProvider) {
            return $callback();
        }

        $lockSeconds = $timeout * max(1, $this->retry['times']) + intdiv($this->retry['max_sleep_ms'], 1000) + 60;

        return $store->lock("registry-fetch:{$source}", $lockSeconds)->block($lockSeconds, $callback);
    }

    private function throttle(string $source, int $intervalMs): void
    {
        $key = "registry-fetch:last:{$source}";
        $last = $this->cache->get($key);
        $now = (int) (microtime(true) * 1000);

        if (is_int($last) && $now - $last < $intervalMs) {
            Sleep::for($intervalMs - ($now - $last))->milliseconds();
        }

        $this->cache->put($key, (int) (microtime(true) * 1000), 3600);
    }

    private function backoff(int $attempt, ?string $retryAfter): void
    {
        $delay = is_numeric($retryAfter)
            ? (int) $retryAfter * 1000
            : $this->retry['sleep_ms'] * (2 ** ($attempt - 1));

        Sleep::for(min($delay, $this->retry['max_sleep_ms']))->milliseconds();
    }

    /**
     * A body shorter than the Content-Length the server declared: the connection closed early.
     * Only checked when the body was not decompressed, where the header counts other bytes.
     */
    private static function isCutShort(Response $response, string $body, bool $decoded): bool
    {
        $declared = $response->header('Content-Length');

        // Content-Length counts the bytes as sent: comparable only when they were not decoded.
        return ctype_digit($declared)
            && (! $decoded || ($response->header('Content-Encoding') === '' && $response->header('X-Encoded-Content-Encoding') === ''))
            && strlen($body) < (int) $declared;
    }

    private static function isChallenge(Response $response): bool
    {
        if (! str_contains(strtolower((string) $response->header('Content-Type')), 'html')) {
            return false;
        }

        // Challenge pages, not ordinary pages that merely load a captcha script for a form.
        return preg_match(
            '/cf-chl|challenge-platform|are you a robot|verify you are human|<title>[^<]*(captcha|access denied|attention required)/i',
            substr($response->body(), 0, 20_000),
        ) === 1;
    }

    /**
     * @param  array<string, scalar|null>  $query
     */
    private static function withQuery(string $url, array $query): string
    {
        $query = array_filter($query, static fn (mixed $value): bool => $value !== null);

        return $query === [] ? $url : $url.(str_contains($url, '?') ? '&' : '?').http_build_query($query);
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Registries\HealthCheck;

use App\Exceptions\RegistryAccessRefused;
use App\Exceptions\RegistryRequestFailed;
use App\Services\Registries\Fetching\RegistryFetcher;
use App\Services\Registries\SourceRegistry;
use Throwable;

final readonly class SourceHealthCheckRunner
{
    public function __construct(
        private SourceRegistry $sources,
        private RegistryFetcher $fetcher,
    ) {}

    /** @return list<SourceHealthCheckResult> */
    public function checkAll(): array
    {
        $results = [];

        foreach ((array) config('registries.health.enabled', []) as $key) {
            if (! is_string($key)) {
                continue;
            }

            $results[] = $this->sources->has($key)
                ? $this->check($key)
                : new SourceHealthCheckResult(
                    key: $key,
                    name: $key,
                    healthy: false,
                    latencyMs: 0,
                    statusCode: null,
                    contentType: null,
                    classification: 'configuration',
                    detail: 'The source is enabled for health checks but is not registered in config/registries.php.',
                    emptyResult: false,
                );
        }

        return $results;
    }

    public function check(string $key): SourceHealthCheckResult
    {
        $knownIssue = config("registries.health.degraded.{$key}");

        return $this->probe($key)->withKnownIssue(is_string($knownIssue) && $knownIssue !== '' ? $knownIssue : null);
    }

    private function probe(string $key): SourceHealthCheckResult
    {
        $started = hrtime(true);

        if (! $this->sources->has($key)) {
            return new SourceHealthCheckResult(
                key: $key,
                name: $key,
                healthy: false,
                latencyMs: 0,
                statusCode: null,
                contentType: null,
                classification: 'configuration',
                detail: 'The source key is not registered in config/registries.php.',
                emptyResult: false,
            );
        }

        try {
            $source = $this->sources->get($key);
            $this->fetcher->forgetLastResponse($key);
            $page = $this->fetcher->withoutPersistingResponses(
                fn () => $source->client()->fetchPage(1),
            );
            $latency = (int) round((hrtime(true) - $started) / 1_000_000);
            $response = $this->fetcher->lastResponse($key);

            foreach ($page->studies as $payload) {
                $source->mapper()->payloadId($payload);
                $source->mapper()->map($payload);
            }

            return new SourceHealthCheckResult(
                key: $key,
                name: $source->name(),
                healthy: true,
                latencyMs: $latency,
                statusCode: $response['status_code'] ?? $page->statusCode,
                contentType: $response['content_type'] ?? $page->contentType,
                classification: 'ok',
                detail: 'The response reached the production adapter and its structure parsed successfully.',
                emptyResult: $page->studies === [],
            );
        } catch (Throwable $exception) {
            $latency = (int) round((hrtime(true) - $started) / 1_000_000);

            return new SourceHealthCheckResult(
                key: $key,
                name: isset($source) ? $source->name() : $key,
                healthy: false,
                latencyMs: $latency,
                statusCode: $exception instanceof RegistryRequestFailed || $exception instanceof RegistryAccessRefused
                    ? (int) $exception->getCode() ?: null
                    : null,
                contentType: null,
                classification: $this->classification($exception),
                detail: $this->safeDetail($exception),
                emptyResult: false,
            );
        }
    }

    private function classification(Throwable $exception): string
    {
        if ($exception instanceof RegistryAccessRefused) {
            return match (true) {
                str_contains($exception->getMessage(), 'HTTP') => 'authentication',
                default => 'configuration',
            };
        }

        if (! $exception instanceof RegistryRequestFailed) {
            return 'parsing';
        }

        if ($exception->getCode() === 429) {
            return 'throttling';
        }

        if ($exception->getCode() >= 400) {
            return $exception->getCode() === 401 || $exception->getCode() === 403 ? 'authentication' : 'connectivity';
        }

        return str_contains(strtolower($exception->getMessage()), 'connect') ? 'connectivity' : 'parsing';
    }

    private function safeDetail(Throwable $exception): string
    {
        $detail = $exception->getMessage();
        $detail = preg_replace('/(authorization|api[_-]?key|service[_-]?key|token|password)(\s*[=:]\s*)[^\s,;]+/i', '$1$2[redacted]', $detail) ?? $detail;

        return preg_replace('/https?:\/\/[^\s]+/', '[registry-url]', $detail) ?? $detail;
    }
}

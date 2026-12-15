<?php

declare(strict_types=1);

namespace App\Services\Registries\HealthCheck;

final readonly class SourceHealthCheckResult
{
    /**
     * @param  string|null  $knownIssue  why the source is listed in `registries.health.degraded`: a failure of
     *                                   such a source is reported as degraded and does not fail the run
     */
    public function __construct(
        public string $key,
        public string $name,
        public bool $healthy,
        public int $latencyMs,
        public ?int $statusCode,
        public ?string $contentType,
        public string $classification,
        public string $detail,
        public bool $emptyResult,
        public ?string $knownIssue = null,
    ) {}

    /** Whether this result should fail the health run: an unhealthy source with no recorded known issue. */
    public function failsRun(): bool
    {
        return ! $this->healthy && $this->knownIssue === null;
    }

    public function withKnownIssue(?string $knownIssue): self
    {
        return new self(
            $this->key,
            $this->name,
            $this->healthy,
            $this->latencyMs,
            $this->statusCode,
            $this->contentType,
            $this->classification,
            $this->detail,
            $this->emptyResult,
            $knownIssue,
        );
    }

    /** @return array{source: string, name: string, outcome: string, latency_ms: int, status_code: int|null, content_type: string|null, classification: string, detail: string, empty_result: bool, known_issue: string|null} */
    public function toArray(): array
    {
        return [
            'source' => $this->key,
            'name' => $this->name,
            'outcome' => match (true) {
                $this->healthy => 'healthy',
                $this->knownIssue !== null => 'degraded',
                default => 'unhealthy',
            },
            'latency_ms' => $this->latencyMs,
            'status_code' => $this->statusCode,
            'content_type' => $this->contentType,
            'classification' => $this->classification,
            'detail' => $this->detail,
            'empty_result' => $this->emptyResult,
            'known_issue' => $this->knownIssue,
        ];
    }
}

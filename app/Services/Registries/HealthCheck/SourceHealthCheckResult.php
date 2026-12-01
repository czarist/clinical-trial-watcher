<?php

declare(strict_types=1);

namespace App\Services\Registries\HealthCheck;

final readonly class SourceHealthCheckResult
{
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
    ) {}

    /** @return array{source: string, name: string, outcome: string, latency_ms: int, status_code: int|null, content_type: string|null, classification: string, detail: string, empty_result: bool} */
    public function toArray(): array
    {
        return [
            'source' => $this->key,
            'name' => $this->name,
            'outcome' => $this->healthy ? 'healthy' : 'unhealthy',
            'latency_ms' => $this->latencyMs,
            'status_code' => $this->statusCode,
            'content_type' => $this->contentType,
            'classification' => $this->classification,
            'detail' => $this->detail,
            'empty_result' => $this->emptyResult,
        ];
    }
}

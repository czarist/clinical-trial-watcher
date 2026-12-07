<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * The clinical trial registry could not be read after the allowed retries.
 */
final class RegistryRequestFailed extends RuntimeException
{
    public static function fromStatus(int $status, ?\Throwable $previous = null): self
    {
        return new self("The registry responded with HTTP {$status}.", $status, $previous);
    }

    public static function fromConnection(\Throwable $previous): self
    {
        return new self('Could not connect to the registry: '.$previous->getMessage(), 0, $previous);
    }

    public static function cutShort(int $received, int $declared): self
    {
        return new self("The registry download ended after {$received} of {$declared} bytes, after the allowed retries.");
    }

    public static function endedEarly(int $received): self
    {
        return new self("The registry download ended early, after {$received} bytes, on every allowed attempt.");
    }

    public static function notCached(string $url): self
    {
        return new self("No stored copy of {$url} to read again; run the import without --from-cache.");
    }

    public static function invalidPayload(): self
    {
        return new self('The registry response does not contain a studies list.');
    }
}

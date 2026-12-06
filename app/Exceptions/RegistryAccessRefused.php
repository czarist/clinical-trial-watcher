<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * A registry request that must not be made or retried: the source's legal review does not
 * allow automated access, robots.txt disallows the URL, or the server blocked the client
 * (login, captcha, HTTP 401/403). Never work around it; ask the registry for permission or
 * an export instead.
 */
final class RegistryAccessRefused extends RuntimeException
{
    private const string ADVICE = 'Ask the registry for permission or a data export instead of retrying.';

    public static function notAllowed(string $source): self
    {
        return new self("Automated access to {$source} is not allowed by its legal review. ".self::ADVICE);
    }

    public static function byRobots(string $source, string $url): self
    {
        return new self("robots.txt disallows {$url} for {$source}. ".self::ADVICE);
    }

    /**
     * The host's robots.txt answered with a server error or not at all: RFC 9309 then treats
     * every path as disallowed until it can be read again.
     */
    public static function robotsUnreachable(string $source, string $url, ?string $reason = null): self
    {
        return new self("robots.txt for {$url} could not be read (".($reason ?? 'server error or no connection')."), so every path of {$source} counts as disallowed (RFC 9309). No request was made; the next run asks again.");
    }

    public static function byServer(string $source, int $status): self
    {
        return new self("{$source} blocked the request (HTTP {$status}, login or captcha). ".self::ADVICE, $status);
    }

    public static function missingContact(): self
    {
        return new self('Set REGISTRY_CONTACT (a URL or email address for registry operators) before reading registries by download or scraping.');
    }
}

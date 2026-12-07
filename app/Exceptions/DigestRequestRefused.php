<?php

declare(strict_types=1);

namespace App\Exceptions;

final class DigestRequestRefused extends ApplicationException
{
    public static function aiDigestOff(): self
    {
        return new self(__('errors.digests.ai_off'));
    }

    #[\Override]
    public function status(): int
    {
        return 422;
    }
}

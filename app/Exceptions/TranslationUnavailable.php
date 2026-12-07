<?php

declare(strict_types=1);

namespace App\Exceptions;

final class TranslationUnavailable extends ApplicationException
{
    public static function off(): self
    {
        return new self(__('errors.translation.off'));
    }

    public static function failed(): self
    {
        return new self(__('errors.translation.failed'));
    }

    #[\Override]
    public function status(): int
    {
        return 503;
    }
}

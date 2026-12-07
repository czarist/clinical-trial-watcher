<?php

declare(strict_types=1);

namespace Tests\Fakes;

use App\Enums\Locale;
use App\Services\Translation\TranslationFailed;
use App\Services\Translation\TranslationResult;
use App\Services\Translation\Translator;

/** Prefixes each text with the target language; records every call. */
final class FakeTranslator implements Translator
{
    /** @var list<array{texts: list<string>, target: Locale}> */
    public array $calls = [];

    public bool $fail = false;

    public function __construct(public ?string $detected = 'en') {}

    #[\Override]
    public function translate(array $texts, Locale $target): TranslationResult
    {
        $this->calls[] = ['texts' => $texts, 'target' => $target];
        if ($this->fail) {
            throw new TranslationFailed('The fake translator is down.');
        }

        return new TranslationResult(
            array_map(static fn (string $text): string => "[{$target->value}] {$text}", $texts),
            $this->detected,
        );
    }

    #[\Override]
    public function name(): string
    {
        return 'fake';
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Translation;

final readonly class TranslationResult
{
    /**
     * @param  list<string>  $texts  translations, in the order of the texts sent
     * @param  string|null  $sourceLanguage  detected language of the first text (ISO 639-1), when known
     */
    public function __construct(
        public array $texts,
        public ?string $sourceLanguage,
    ) {}
}

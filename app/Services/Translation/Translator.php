<?php

declare(strict_types=1);

namespace App\Services\Translation;

use App\Enums\Locale;

/**
 * Machine translation of registry text. Tests bind Tests\Fakes\FakeTranslator.
 */
interface Translator
{
    /**
     * Translates each text into the language of the given locale, detecting the source language.
     *
     * @param  list<string>  $texts
     *
     * @throws TranslationFailed when the service cannot be reached or answers with an error
     */
    public function translate(array $texts, Locale $target): TranslationResult;

    /** A short name shown with each translation, such as "LibreTranslate". */
    public function name(): string;
}

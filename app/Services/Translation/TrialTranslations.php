<?php

declare(strict_types=1);

namespace App\Services\Translation;

use App\Enums\Locale;
use App\Exceptions\TranslationUnavailable;
use App\Models\ClinicalTrials\ClinicalTrial;
use App\Models\ClinicalTrials\ClinicalTrialTranslation;

/**
 * A study's registry text in the reader's language: the stored translation when the original
 * has not changed since, or a new one from the translator, stored for every later reader.
 */
final readonly class TrialTranslations
{
    /** Text fields shown on the study page, in the order they are sent. */
    private const array FIELDS = ['brief_title', 'official_title', 'brief_summary', 'eligibility_criteria'];

    public function __construct(
        private Translator $translator,
        private bool $enabled,
        private int $maxChars,
    ) {}

    public function enabled(): bool
    {
        return $this->enabled;
    }

    /** The stored translation, if it still matches the study's text; never calls the translator. */
    public function stored(ClinicalTrial $trial, Locale $locale): ?ClinicalTrialTranslation
    {
        $translation = ClinicalTrialTranslation::query()
            ->where('clinical_trial_id', $trial->id)
            ->where('locale', $locale->value)
            ->first();

        return $translation !== null && $translation->source_hash === $this->hash($trial) ? $translation : null;
    }

    /**
     * @throws TranslationUnavailable when translation is off or the translator fails
     */
    public function translate(ClinicalTrial $trial, Locale $locale): ClinicalTrialTranslation
    {
        if (! $this->enabled) {
            throw TranslationUnavailable::off();
        }

        if (($stored = $this->stored($trial, $locale)) !== null) {
            return $stored;
        }

        $original = $this->original($trial);
        $keys = [];
        $texts = [];
        foreach ($original as $key => $value) {
            foreach ((array) $value as $index => $text) {
                $keys[] = [$key, is_array($value) ? $index : null];
                $texts[] = $text;
            }
        }

        try {
            $result = $this->translator->translate($texts, $locale);
        } catch (TranslationFailed $exception) {
            report($exception);

            throw TranslationUnavailable::failed();
        }

        $sameLanguage = $result->sourceLanguage !== null
            && LibreTranslateTranslator::code($locale) === $result->sourceLanguage;

        $fields = [];
        foreach ($keys as $position => [$key, $index]) {
            if ($index === null) {
                $fields[$key] = $result->texts[$position];
            } else {
                $fields[$key][$index] = $result->texts[$position];
            }
        }

        return ClinicalTrialTranslation::query()->updateOrCreate(
            ['clinical_trial_id' => $trial->id, 'locale' => $locale->value],
            [
                'source_hash' => $this->hash($trial),
                'source_language' => $result->sourceLanguage,
                'same_language' => $sameLanguage,
                'fields' => $sameLanguage ? null : $fields,
                'translator' => $this->translator->name(),
            ],
        );
    }

    /**
     * The non-empty text to translate, within the character budget: the eligibility criteria,
     * usually the longest field, are cut first.
     *
     * @return array<string, string|list<string>>
     */
    private function original(ClinicalTrial $trial): array
    {
        $text = [];
        foreach (self::FIELDS as $field) {
            $value = trim((string) $trial->getAttribute($field));
            if ($value !== '' && ! ($field === 'official_title' && $value === trim((string) $trial->brief_title))) {
                $text[$field] = $value;
            }
        }

        $conditions = $trial->conditions()->orderBy('id')->pluck('condition')
            ->map(static fn (mixed $condition): string => trim((string) $condition))
            ->filter(static fn (string $condition): bool => $condition !== '')
            ->values()->all();
        if ($conditions !== []) {
            $text['conditions'] = $conditions;
        }

        $length = array_sum(array_map(static fn (string|array $value): int => mb_strlen(implode(' ', (array) $value)), $text));
        if ($length > $this->maxChars && isset($text['eligibility_criteria'])) {
            $keep = max(0, mb_strlen($text['eligibility_criteria']) - ($length - $this->maxChars));
            $text['eligibility_criteria'] = mb_substr($text['eligibility_criteria'], 0, $keep);
            if ($text['eligibility_criteria'] === '') {
                unset($text['eligibility_criteria']);
            }
        }

        return $text;
    }

    private function hash(ClinicalTrial $trial): string
    {
        return sha1((string) json_encode($this->original($trial)));
    }
}

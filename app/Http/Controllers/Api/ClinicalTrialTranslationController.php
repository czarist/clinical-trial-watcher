<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\Locale;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClinicalTrialTranslationResource;
use App\Models\ClinicalTrials\ClinicalTrial;
use App\Services\ClinicalTrials\Search\TrialSearchService;
use App\Services\Translation\TrialTranslations;
use Illuminate\Http\JsonResponse;

/**
 * A study's registry text in a reader language: read a stored machine translation, or ask
 * for one (free for every user, limited per hour). The original stays in the study itself.
 */
final class ClinicalTrialTranslationController extends Controller
{
    public function __construct(
        private readonly TrialSearchService $search,
        private readonly TrialTranslations $translations,
    ) {}

    public function show(string $source, string $sourceId, string $locale): ClinicalTrialTranslationResource|JsonResponse
    {
        $translation = $this->translations->stored($this->trial($source, $sourceId), $this->locale($locale));

        return $translation === null
            ? response()->json(['message' => 'Not translated yet.'], 404)
            : new ClinicalTrialTranslationResource($translation);
    }

    public function store(string $source, string $sourceId, string $locale): ClinicalTrialTranslationResource
    {
        return new ClinicalTrialTranslationResource(
            $this->translations->translate($this->trial($source, $sourceId), $this->locale($locale)),
        );
    }

    private function trial(string $source, string $sourceId): ClinicalTrial
    {
        $trial = $this->search->findBySource($source, $sourceId);
        abort_if($trial === null, 404, 'Study not found.');

        return $trial;
    }

    private function locale(string $code): Locale
    {
        $locale = Locale::fromCode($code);
        abort_if($locale === null, 404, 'Unknown language.');

        return $locale;
    }
}

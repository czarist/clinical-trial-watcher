<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\ClinicalTrials\ClinicalTrialTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ClinicalTrialTranslation
 */
final class ClinicalTrialTranslationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    #[\Override]
    public function toArray(Request $request): array
    {
        return [
            'locale' => $this->locale,
            'source_language' => $this->source_language,
            'same_language' => $this->same_language,
            'fields' => $this->fields,
            'translator' => $this->translator,
            'translated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}

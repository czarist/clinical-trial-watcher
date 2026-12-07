<?php

declare(strict_types=1);

namespace App\Models\ClinicalTrials;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $clinical_trial_id
 * @property string $locale
 * @property string $source_hash
 * @property string|null $source_language
 * @property bool $same_language
 * @property array<string, mixed>|null $fields
 * @property string $translator
 */
final class ClinicalTrialTranslation extends Model
{
    protected $fillable = ['clinical_trial_id', 'locale', 'source_hash', 'source_language', 'same_language', 'fields', 'translator'];

    /**
     * @return array<string, string>
     */
    #[\Override]
    protected function casts(): array
    {
        return [
            'same_language' => 'boolean',
            'fields' => 'array',
        ];
    }

    /**
     * @return BelongsTo<ClinicalTrial, $this>
     */
    public function trial(): BelongsTo
    {
        return $this->belongsTo(ClinicalTrial::class, 'clinical_trial_id');
    }
}

<?php

declare(strict_types=1);

namespace App\Services\ClinicalTrials\Search\Filters;

use App\Services\ClinicalTrials\Search\TrialSearchCriteria;
use Illuminate\Database\Eloquent\Builder;

/**
 * Studies registered in one of the chosen registries: the record shown, or any other
 * registration of the same study, comes from it.
 */
final class SourceFilter implements TrialFilter
{
    #[\Override]
    public function apply(Builder $query, TrialSearchCriteria $criteria): void
    {
        if ($criteria->sources === []) {
            return;
        }

        $base = $query->getQuery();

        // The ids of the chosen registries' records and of the studies they are duplicates of,
        // collected once from indexes. Comparing only ids keeps MySQL from reading every full
        // study row (each holds its raw registry record) to check its registry.
        $matched = $base->newQuery()
            ->select('registered.id')
            ->from('clinical_trials as registered')
            ->whereIn('registered.source', $criteria->sources)
            ->union($base->newQuery()
                ->select('duplicate.canonical_trial_id')
                ->from('clinical_trials as duplicate')
                ->whereIn('duplicate.source', $criteria->sources)
                ->whereNotNull('duplicate.canonical_trial_id'));

        $query->whereIn('clinical_trials.id', fn ($ids) => $ids->select('matched.id')->fromSub($matched, 'matched'));
    }
}

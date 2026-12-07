<?php

declare(strict_types=1);

namespace App\Services\ClinicalTrials\Search;

use App\Models\ClinicalTrials\ClinicalTrial;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final readonly class TrialSearchService
{
    public const int MAX_PER_PAGE = 100;

    public function __construct(private TrialQuery $query) {}

    /**
     * @return LengthAwarePaginator<int, ClinicalTrial>
     */
    public function search(TrialSearchCriteria $criteria, TrialSort $sort = TrialSort::LastUpdateDesc, int $perPage = 20): LengthAwarePaginator
    {
        $query = $this->query->build($criteria);
        $sort->apply($query, $criteria);

        // Deferred join: the page is chosen by id alone, which the sort indexes answer without
        // reading the rows, and only that page's studies are then loaded. Selecting every
        // column up front made MySQL read each candidate row (each holds its raw registry
        // record) before checking the filters: minutes for a filter matching few studies.
        $page = $query->select('clinical_trials.id')
            ->paginate(min(max($perPage, 1), self::MAX_PER_PAGE))
            ->withQueryString();

        $ids = $page->getCollection()->modelKeys();
        $trials = ClinicalTrial::query()
            ->whereKey($ids)
            ->with('conditions')
            ->withCount('locations')
            ->get()
            ->keyBy('id');

        $page->setCollection(collect($ids)->map(fn (int $id): ?ClinicalTrial => $trials->get($id))->filter()->values());

        return $page;
    }

    public function findByNctId(string $nctId): ?ClinicalTrial
    {
        return $this->withDetails(ClinicalTrial::query()->where('nct_id', $nctId))->first();
    }

    /**
     * A study by the registry it comes from and its identifier there, for records without an NCT number.
     */
    public function findBySource(string $source, string $sourceId): ?ClinicalTrial
    {
        return $this->withDetails(ClinicalTrial::query()->where('source', $source)->where('source_id', $sourceId))->first();
    }

    /**
     * @param  Builder<ClinicalTrial>  $query
     * @return Builder<ClinicalTrial>
     */
    private function withDetails(Builder $query): Builder
    {
        return $query->with([
            ...ClinicalTrial::SYNCED_RELATIONS,
            'identifiers',
            'canonical:id,source,source_id,nct_id',
            'duplicates:id,source,source_id,nct_id,canonical_trial_id',
            'trialChanges' => fn ($query) => $query->latest('id')->limit(50),
        ]);
    }
}

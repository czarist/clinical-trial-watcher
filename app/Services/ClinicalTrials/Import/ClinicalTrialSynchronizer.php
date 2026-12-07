<?php

declare(strict_types=1);

namespace App\Services\ClinicalTrials\Import;

use App\Enums\TrialChangeType;
use App\Models\ClinicalTrials\ClinicalTrial;
use App\Models\ImportRun;
use App\Services\ClinicalTrials\Changes\ChangeDetector;
use App\Services\ClinicalTrials\Changes\TrackedFacts;
use App\Services\Registries\ClinicalTrialsGovSource;
use App\Services\Registries\Deduplication\DuplicateLinker;
use App\Services\Registries\Identifiers\IdentifierParser;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\DetectsConcurrencyErrors;
use Throwable;

/**
 * Persists one mapped study, its related lists and its change record atomically.
 *
 * The record is matched by its registry and its identifier there (for ClinicalTrials.gov, the
 * NCT number), so importing it again updates it. Every related list is replaced with the
 * current one, including empty lists, and only rows of this record are deleted. Its registry
 * identifiers are indexed and, in the same transaction, the record is linked to other
 * registrations of the same study (see DuplicateLinker).
 *
 * A record whose normalized content (MappedStudy::contentHash) equals the stored hash is
 * unchanged: only its raw payload is refreshed, without rewriting relations or identifiers.
 *
 * Changes: a new study is recorded as created and its tracked facts become the baseline.
 * A study imported before facts were tracked gets its baseline on this import, without
 * structured details except a status change, which the previous column shows. Otherwise the
 * previous and current facts are compared. A change record is written, in the same
 * transaction, only when a column or a tracked fact differs; its fingerprint makes it unique.
 */
final readonly class ClinicalTrialSynchronizer
{
    use DetectsConcurrencyErrors;

    /** Attributes ignored when deciding whether a study changed. */
    private const array VOLATILE_ATTRIBUTES = ['raw_json', 'raw_format', 'raw_document', 'raw_url', 'tracked_facts', 'content_hash', 'updated_at'];

    /**
     * Tries of a study's transaction when it deadlocks or times out on a lock with a concurrent
     * import. Each retry waits a random, growing pause: retried at once, the same transactions
     * met again and most studies of a busy run failed (498 of 1,243 in one ClinicalTrials.gov run).
     */
    private const int TRANSACTION_ATTEMPTS = 6;

    /** Upper bound of the pause before a retry, in milliseconds, multiplied by the attempt. */
    private const int RETRY_PAUSE_MS = 500;

    public function __construct(
        private ConnectionInterface $db,
        private DuplicateLinker $linker,
        private IdentifierParser $identifiers = new IdentifierParser,
        private ChangeDetector $detector = new ChangeDetector,
    ) {}

    public function sync(MappedStudy $study, ?ImportRun $run = null): SyncOutcome
    {
        return retry(
            self::TRANSACTION_ATTEMPTS,
            fn (): SyncOutcome => $this->write($study, $run),
            fn (int $attempt): int => random_int(50, self::RETRY_PAUSE_MS) * $attempt,
            // A deadlock rolls back an enclosing transaction too, so only a top-level write is retried.
            fn (Throwable $e): bool => $this->db->transactionLevel() === 0 && $this->causedByConcurrencyError($e),
        );
    }

    private function write(MappedStudy $study, ?ImportRun $run): SyncOutcome
    {
        return $this->db->transaction(function () use ($study, $run): SyncOutcome {
            $trial = ClinicalTrial::query()
                ->where('source', $study->source)
                ->where('source_id', $study->sourceId)
                ->lockForUpdate()
                ->first()
                ?? new ClinicalTrial(['source' => $study->source, 'source_id' => $study->sourceId]);

            $isNew = ! $trial->exists;
            $contentHash = $study->contentHash();

            if (! $isNew && $trial->content_hash === $contentHash) {
                $this->refreshRaw($trial, $study);

                return SyncOutcome::Unchanged;
            }

            $previousStatus = $trial->overall_status;
            $previousFacts = is_array($trial->tracked_facts) ? TrackedFacts::fromArray($trial->tracked_facts) : null;

            $trial->fill([...$study->attributes, 'nct_id' => $study->nctId, 'content_hash' => $contentHash, ...$this->rawAttributes($study)]);

            if ($study->facts !== null) {
                $trial->tracked_facts = $study->facts->toArray();
            }

            $details = $isNew ? [] : $this->details($previousFacts, $study->facts, $previousStatus, $trial->overall_status);
            $outcome = match (true) {
                $isNew => SyncOutcome::Created,
                $details !== [] || $this->hasChanges($trial) => SyncOutcome::Updated,
                default => SyncOutcome::Unchanged,
            };
            $trial->save();

            foreach ($study->relations as $relation => $rows) {
                $trial->{$relation}()->delete();

                if ($rows !== []) {
                    $trial->{$relation}()->createMany($rows);
                }
            }

            $this->linker->index($trial, $this->identifiers->fromStudy($study));

            if ($outcome !== SyncOutcome::Unchanged) {
                $this->recordChange($trial, $run, $isNew, $previousStatus, $details, $previousFacts, $study->facts);
            }

            return $outcome;
        });
    }

    /**
     * @return array<string, string|null>
     */
    private function rawAttributes(MappedStudy $study): array
    {
        return $study->raw === null ? [] : [
            'raw_format' => $study->raw->format,
            'raw_document' => $study->raw->content,
            'raw_url' => $study->raw->url,
        ];
    }

    private function refreshRaw(ClinicalTrial $trial, MappedStudy $study): void
    {
        $trial->fill($this->rawAttributes($study));

        if (array_key_exists('raw_json', $study->attributes)) {
            $trial->raw_json = $study->attributes['raw_json'];
        }

        if ($trial->isDirty()) {
            $trial->saveQuietly();
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function details(?TrackedFacts $before, ?TrackedFacts $after, ?string $previousStatus, ?string $status): array
    {
        if ($before !== null && $after !== null) {
            return $this->detector->diff($before, $after);
        }

        // Baseline: only the status column can be compared.
        return $previousStatus !== $status
            ? [['field' => 'overall_status', 'before' => $previousStatus, 'after' => $status]]
            : [];
    }

    private function hasChanges(ClinicalTrial $trial): bool
    {
        return array_diff(array_keys($trial->getDirty()), self::VOLATILE_ATTRIBUTES) !== [];
    }

    /**
     * @param  list<array<string, mixed>>  $details
     */
    private function recordChange(
        ClinicalTrial $trial,
        ?ImportRun $run,
        bool $isNew,
        ?string $previousStatus,
        array $details,
        ?TrackedFacts $previousFacts,
        ?TrackedFacts $facts,
    ): void {
        $statusChanged = ! $isNew && $previousStatus !== $trial->overall_status;
        $type = match (true) {
            $isNew => TrialChangeType::Created,
            $statusChanged => TrialChangeType::StatusChanged,
            default => TrialChangeType::Updated,
        };

        $fingerprint = hash('sha256', json_encode([
            // ClinicalTrials.gov records keep their NCT number here, as before other registries.
            $trial->source === ClinicalTrialsGovSource::KEY ? $trial->source_id : $trial->source.':'.$trial->source_id,
            $type->value,
            $previousFacts?->hash(),
            $facts?->hash(),
            $trial->last_update_post_date?->toDateString(),
            $details,
        ], JSON_THROW_ON_ERROR));

        $trial->trialChanges()->firstOrCreate(['fingerprint' => $fingerprint], [
            'import_run_id' => $run?->id,
            'type' => $type,
            'previous_status' => $isNew ? null : $previousStatus,
            'new_status' => $trial->overall_status,
            'details' => $isNew ? null : $details,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Digests;

use App\Enums\DigestStatus;
use App\Exceptions\DigestRequestRefused;
use App\Exceptions\PaidFeatureRequired;
use App\Jobs\GenerateDigestJob;
use App\Models\Alert;
use App\Models\Digest;
use Carbon\CarbonImmutable;

/**
 * AI digests are generated only when a user asks for one, so the AI provider is not called
 * for summaries nobody reads. A request covers the alert's last full day or week; asking
 * again for the same window returns the same edition instead of generating it twice, and
 * each change's summary is shared across alerts and users through ChangeSummary.
 */
final readonly class DigestRequester
{
    public function __construct(private DigestGenerator $generator) {}

    public function request(Alert $alert, CarbonImmutable $now): Digest
    {
        $alert->loadMissing(['user', 'team.owner']);

        if (! $alert->is_active || ! $alert->ai_digest_enabled) {
            throw DigestRequestRefused::aiDigestOff();
        }

        if (! $this->generator->isEntitled($alert)) {
            throw PaidFeatureRequired::aiDigests();
        }

        [$start, $end] = $alert->ai_digest_frequency->windowEndingBefore($now);
        $digest = $this->generator->edition($alert, $start, $end);

        if ($digest->wasRecentlyCreated || $digest->status === DigestStatus::Pending) {
            // A pending edition from an earlier request is queued again; the job is unique per
            // alert and window, so a request repeated while it runs does not queue a second one.
            GenerateDigestJob::dispatch($alert->id, $start->toIso8601String(), $end->toIso8601String());
            // A synchronous queue has already finished it.
            $digest->refresh();
        }

        return $digest;
    }
}

<?php

declare(strict_types=1);

use App\Jobs\ImportClinicalTrialsJob;
use App\Services\ClinicalTrials\Import\ImportOptions;
use App\Services\Registries\ClinicalTrialsGovSource;
use App\Services\Registries\RegistryAccessGuide;
use Illuminate\Support\Facades\Schedule;

// Incremental import of every registry that may run today (not waiting for a key or a written
// permission): studies updated since its last successful run; the first run reads everything.
// The registries are listed when the task runs, not when the app boots, and the jobs queue on
// the "imports" connection, where they run one after another.
Schedule::call(function (RegistryAccessGuide $registries): void {
    foreach ($registries->publicSources() as $registry) {
        ImportClinicalTrialsJob::dispatch(new ImportOptions(
            pageSize: $registry['key'] === ClinicalTrialsGovSource::KEY ? (int) config('clinicaltrials.page_size') : 100,
            source: $registry['key'],
        ));
    }
})
    ->dailyAt((string) config('clinicaltrials.schedule_time'))
    ->name('registries:import')
    ->withoutOverlapping();

Schedule::command('alerts:send-digests daily')->dailyAt('07:00');
Schedule::command('alerts:send-digests weekly')->weeklyOn(1, '07:00');

// AI digests are not scheduled: a user asks for one (POST /api/alerts/{alert}/digests), so the AI
// provider is called only for summaries someone wants. `digests:dispatch` stays for the operator.

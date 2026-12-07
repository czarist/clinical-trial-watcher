<?php

declare(strict_types=1);

namespace Tests\Feature\Import;

use App\Jobs\ImportClinicalTrialsJob;
use App\Services\ClinicalTrials\Import\ImportOptions;
use App\Services\Registries\RegistryAccessGuide;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

final class ImportScheduleTest extends TestCase
{
    public function test_every_registry_that_may_run_is_imported_daily_and_the_others_are_not(): void
    {
        Queue::fake();
        $task = collect($this->app->make(Schedule::class)->events())
            ->sole(fn (Event $event): bool => $event->description === 'registries:import');

        $task->run($this->app);

        $open = array_column($this->app->make(RegistryAccessGuide::class)->publicSources(), 'key');
        $this->assertContains('isrctn', $open);
        $this->assertNotContains('nci_cts', $open); // waiting for an operator key
        Queue::assertPushed(ImportClinicalTrialsJob::class, count($open));
        foreach ($open as $key) {
            Queue::assertPushed(ImportClinicalTrialsJob::class, fn (ImportClinicalTrialsJob $job): bool => $job->options->source === $key);
        }
        Queue::assertNotPushed(ImportClinicalTrialsJob::class, fn (ImportClinicalTrialsJob $job): bool => $job->options->source === 'nci_cts');
    }

    public function test_imports_queue_on_a_connection_that_outlasts_the_job(): void
    {
        $job = new ImportClinicalTrialsJob(new ImportOptions(source: 'isrctn'));

        $this->assertSame('imports', $job->connection);
        $this->assertGreaterThan($job->timeout, (int) config('queue.connections.imports.retry_after'));
    }
}

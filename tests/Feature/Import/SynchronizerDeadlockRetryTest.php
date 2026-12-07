<?php

declare(strict_types=1);

namespace Tests\Feature\Import;

use App\Services\ClinicalTrials\Import\ClinicalTrialSynchronizer;
use App\Services\ClinicalTrials\Import\MappedStudy;
use App\Services\ClinicalTrials\Import\SyncOutcome;
use App\Services\Registries\Deduplication\DuplicateLinker;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Sleep;
use Mockery;
use Mockery\MockInterface;
use PDOException;
use RuntimeException;
use Tests\Fakes\FakeRegistrySource;
use Tests\TestCase;

/**
 * Concurrent imports deadlock on shared rows; a study's transaction is tried again after a
 * pause instead of failing the study.
 */
final class SynchronizerDeadlockRetryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Sleep::fake();
    }

    public function test_a_deadlocked_study_is_written_after_a_pause(): void
    {
        $failures = 2;
        $db = $this->connection(0, function () use (&$failures): SyncOutcome {
            if ($failures-- > 0) {
                throw $this->deadlock();
            }

            return SyncOutcome::Created;
        });

        $this->assertSame(SyncOutcome::Created, $this->synchronizer($db)->sync($this->study()));
        Sleep::assertSleptTimes(2);
    }

    public function test_a_study_that_keeps_deadlocking_fails_after_the_last_try(): void
    {
        $tries = 0;
        $db = $this->connection(0, function () use (&$tries): never {
            $tries++;

            throw $this->deadlock();
        });

        try {
            $this->synchronizer($db)->sync($this->study());
            $this->fail('The deadlock was not reported.');
        } catch (QueryException) {
            $this->assertSame(6, $tries);
        }
    }

    public function test_other_errors_and_writes_inside_an_open_transaction_are_not_retried(): void
    {
        $tries = 0;
        $failing = $this->connection(0, function () use (&$tries): never {
            $tries++;

            throw new RuntimeException('Disk full');
        });
        $nested = $this->connection(1, function () use (&$tries): never {
            $tries++;

            throw $this->deadlock();
        });

        foreach ([$failing, $nested] as $db) {
            try {
                $this->synchronizer($db)->sync($this->study());
            } catch (RuntimeException) {
            }
        }

        $this->assertSame(2, $tries);
        Sleep::assertNeverSlept();
    }

    private function connection(int $level, \Closure $transaction): ConnectionInterface
    {
        return Mockery::mock(ConnectionInterface::class, function (MockInterface $mock) use ($level, $transaction): void {
            $mock->allows('transactionLevel')->andReturn($level);
            $mock->allows('transaction')->andReturnUsing($transaction);
        });
    }

    private function synchronizer(ConnectionInterface $db): ClinicalTrialSynchronizer
    {
        return new ClinicalTrialSynchronizer($db, $this->app->make(DuplicateLinker::class));
    }

    private function study(): MappedStudy
    {
        return (new FakeRegistrySource)->map(['id' => 'TR-1']);
    }

    private function deadlock(): QueryException
    {
        return new QueryException('mysql', 'insert into clinical_trial_conditions', [], new PDOException('SQLSTATE[40001]: Serialization failure: 1213 Deadlock found when trying to get lock; try restarting transaction'));
    }
}

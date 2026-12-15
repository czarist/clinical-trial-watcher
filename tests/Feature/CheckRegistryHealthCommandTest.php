<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Exceptions\RegistryRequestFailed;
use App\Services\Registries\Fetching\RegistryFetcher;
use App\Services\Registries\HealthCheck\SourceHealthCheckRunner;
use App\Services\Registries\SourceRegistry;
use Tests\Fakes\FakeRegistrySource;
use Tests\TestCase;

final class CheckRegistryHealthCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $registry = new SourceRegistry($this->app, [FakeRegistrySource::KEY => FakeRegistrySource::class]);
        $this->app->instance(SourceHealthCheckRunner::class, new SourceHealthCheckRunner($registry, $this->app->make(RegistryFetcher::class)));
        config(['registries.health.enabled' => [FakeRegistrySource::KEY]]);
    }

    protected function tearDown(): void
    {
        FakeRegistrySource::reset();
        parent::tearDown();
    }

    public function test_an_unhealthy_source_fails_the_run(): void
    {
        config(['registries.health.degraded' => []]);
        FakeRegistrySource::$exception = RegistryRequestFailed::fromStatus(503);

        $this->artisan('registries:check-health')
            ->expectsOutputToContain('"outcome":"unhealthy"')
            ->assertExitCode(1);
    }

    public function test_a_degraded_source_is_reported_without_failing_the_run(): void
    {
        config(['registries.health.degraded' => [FakeRegistrySource::KEY => 'Upstream cuts downloads short.']]);
        FakeRegistrySource::$exception = RegistryRequestFailed::fromStatus(503);

        $this->artisan('registries:check-health')
            ->expectsOutputToContain('"outcome":"degraded"')
            ->expectsOutputToContain('"known_issue":"Upstream cuts downloads short."')
            ->assertExitCode(0);
    }
}

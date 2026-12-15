<?php

declare(strict_types=1);

namespace Tests\Unit\Registries;

use App\Enums\AccessMethod;
use App\Exceptions\RegistryAccessRefused;
use App\Exceptions\RegistryRequestFailed;
use App\Services\Registries\Fetching\RegistryFetcher;
use App\Services\Registries\HealthCheck\SourceHealthCheckRunner;
use App\Services\Registries\SourceRegistry;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\Fakes\FakeRegistrySource;
use Tests\TestCase;

final class SourceHealthCheckRunnerTest extends TestCase
{
    protected function tearDown(): void
    {
        FakeRegistrySource::reset();
        parent::tearDown();
    }

    public function test_it_reports_a_parsed_response_as_healthy(): void
    {
        FakeRegistrySource::$payloads = [[
            'id' => 'ISRCTN12345678',
            'title' => 'Healthy response',
            'status' => 'Recruiting',
        ]];

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertTrue($result->healthy);
        $this->assertSame('ok', $result->classification);
        $this->assertFalse($result->emptyResult);
        $this->assertNull($result->statusCode);
        $this->assertNull($result->contentType);
    }

    public function test_it_distinguishes_a_valid_empty_response(): void
    {
        FakeRegistrySource::$payloads = [];

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertTrue($result->healthy);
        $this->assertTrue($result->emptyResult);
    }

    public function test_it_classifies_a_malformed_payload_as_parsing_failure(): void
    {
        FakeRegistrySource::$payloads = [['title' => 'Missing identifier']];

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertFalse($result->healthy);
        $this->assertSame('parsing', $result->classification);
    }

    public function test_it_classifies_throttling(): void
    {
        FakeRegistrySource::$exception = RegistryRequestFailed::fromStatus(429);

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertFalse($result->healthy);
        $this->assertSame(429, $result->statusCode);
        $this->assertSame('throttling', $result->classification);
    }

    public function test_it_classifies_upstream_failures(): void
    {
        FakeRegistrySource::$exception = RegistryRequestFailed::fromStatus(503);

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertFalse($result->healthy);
        $this->assertSame(503, $result->statusCode);
        $this->assertSame('connectivity', $result->classification);
    }

    public function test_it_redacts_secrets_from_failure_details(): void
    {
        FakeRegistrySource::$exception = new RegistryRequestFailed('service_key=top-secret');

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertStringNotContainsString('top-secret', $result->detail);
        $this->assertStringContainsString('[redacted]', $result->detail);
    }

    public function test_it_reports_an_unknown_configured_source(): void
    {
        $result = $this->runner()->check('missing_source');

        $this->assertFalse($result->healthy);
        $this->assertSame('configuration', $result->classification);
    }

    public function test_it_reports_server_access_blocks_with_their_http_status(): void
    {
        FakeRegistrySource::$exception = RegistryAccessRefused::byServer('Test Registry', 403);

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertSame(403, $result->statusCode);
        $this->assertSame('authentication', $result->classification);
    }

    public function test_a_refusal_by_the_legal_review_is_a_configuration_failure(): void
    {
        FakeRegistrySource::$exception = RegistryAccessRefused::notAllowed('Test Registry');

        $this->assertSame('configuration', $this->runner()->check(FakeRegistrySource::KEY)->classification);
    }

    public function test_it_checks_remaining_sources_after_a_configuration_failure(): void
    {
        config(['registries.health.enabled' => [FakeRegistrySource::KEY, 'missing_source']]);

        $results = $this->runner()->checkAll();

        $this->assertCount(2, $results);
        $this->assertTrue($results[0]->healthy);
        $this->assertFalse($results[1]->healthy);
    }

    public function test_read_only_health_fetches_do_not_read_or_write_registry_storage(): void
    {
        FakeRegistrySource::$method = AccessMethod::Api;
        config([
            'registries.fetching.disk' => 'local',
            'registries.fetching.contact' => 'https://watcher.example/contact',
            'registries.fetching.min_interval_ms' => 0,
            'registries.fetching.retry' => ['times' => 1, 'sleep_ms' => 0, 'max_sleep_ms' => 0],
        ]);
        Storage::fake('local');
        Http::fake(['registry.test/trials*' => Http::response('{"studies":[]}', 200, ['Content-Type' => 'application/json'])]);

        $queries = [];
        DB::listen(static function (QueryExecuted $query) use (&$queries): void {
            $queries[] = $query->sql;
        });

        $fetcher = $this->app->make(RegistryFetcher::class);
        $document = $fetcher->withoutPersistingResponses(
            fn () => $fetcher->get(new FakeRegistrySource, 'https://registry.test/trials', ['page' => 1]),
        );

        $this->assertSame(200, $document->statusCode);
        $this->assertSame('application/json', $fetcher->lastResponse(FakeRegistrySource::KEY)['content_type']);
        $this->assertSame([], $queries);
        $this->assertSame([], Storage::disk('local')->allFiles('registry-raw'));
    }

    public function test_it_classifies_refused_automated_access(): void
    {
        FakeRegistrySource::$allowed = false;

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertFalse($result->healthy);
        $this->assertSame('configuration', $result->classification);
    }

    public function test_a_failure_of_a_source_with_a_known_issue_is_degraded_and_does_not_fail_the_run(): void
    {
        config(['registries.health.degraded' => [FakeRegistrySource::KEY => 'Upstream cuts downloads short.']]);
        FakeRegistrySource::$exception = RegistryRequestFailed::fromStatus(503);

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertFalse($result->healthy);
        $this->assertFalse($result->failsRun());
        $this->assertSame('degraded', $result->toArray()['outcome']);
        $this->assertSame('Upstream cuts downloads short.', $result->toArray()['known_issue']);
        $this->assertSame('connectivity', $result->classification);
    }

    public function test_a_source_with_a_known_issue_that_recovers_is_reported_healthy(): void
    {
        config(['registries.health.degraded' => [FakeRegistrySource::KEY => 'Upstream cuts downloads short.']]);
        FakeRegistrySource::$payloads = [['id' => 'ISRCTN12345678', 'title' => 'Recovered', 'status' => 'Recruiting']];

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertTrue($result->healthy);
        $this->assertSame('healthy', $result->toArray()['outcome']);
        $this->assertSame('Upstream cuts downloads short.', $result->toArray()['known_issue']);
    }

    public function test_a_failure_without_a_known_issue_fails_the_run(): void
    {
        config(['registries.health.degraded' => ['another_registry' => 'Not this one.']]);
        FakeRegistrySource::$exception = RegistryRequestFailed::fromStatus(503);

        $result = $this->runner()->check(FakeRegistrySource::KEY);

        $this->assertTrue($result->failsRun());
        $this->assertSame('unhealthy', $result->toArray()['outcome']);
        $this->assertNull($result->toArray()['known_issue']);
    }

    private function runner(): SourceHealthCheckRunner
    {
        $registry = new SourceRegistry($this->app, [
            FakeRegistrySource::KEY => FakeRegistrySource::class,
        ]);

        return new SourceHealthCheckRunner($registry, $this->app->make(RegistryFetcher::class));
    }
}

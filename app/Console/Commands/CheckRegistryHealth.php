<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Registries\HealthCheck\SourceHealthCheckRunner;
use Illuminate\Console\Command;

final class CheckRegistryHealth extends Command
{
    protected $signature = 'registries:check-health {--source=* : Check only one or more configured source keys}';

    protected $description = 'Check live registry adapters without writing to the database';

    public function handle(SourceHealthCheckRunner $runner): int
    {
        /** @var list<string> $requested */
        $requested = array_values(array_filter((array) $this->option('source')));
        $results = $requested === []
            ? $runner->checkAll()
            : array_map($runner->check(...), $requested);

        $failed = false;

        foreach ($results as $result) {
            $this->line(json_encode($result->toArray(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            // A source listed in registries.health.degraded is still checked and reported, but its
            // known failure does not fail the run.
            if ($result->failsRun()) {
                $failed = true;
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}

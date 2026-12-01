<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

final class CoverageGateTest extends TestCase
{
    public function test_it_enforces_line_method_and_class_thresholds_independently(): void
    {
        $coverageFile = tempnam(sys_get_temp_dir(), 'coverage-');

        if ($coverageFile === false) {
            self::fail('Could not create a temporary coverage file.');
        }

        file_put_contents($coverageFile, <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<coverage>
  <project>
    <metrics files="1" classes="2" methods="10" coveredmethods="7" statements="10" coveredstatements="9"/>
  </project>
  <file name="/var/www/html/app/Example.php">
    <class name="App\\Example" namespace="App">
      <metrics methods="5" coveredmethods="5" statements="5" coveredstatements="5"/>
    </class>
    <class name="App\\UncoveredExample" namespace="App">
      <metrics methods="5" coveredmethods="3" statements="5" coveredstatements="4"/>
    </class>
    <line num="1" type="stmt" count="1"/>
    <line num="2" type="stmt" count="1"/>
    <line num="3" type="stmt" count="1"/>
    <line num="4" type="stmt" count="1"/>
    <line num="5" type="stmt" count="1"/>
    <line num="6" type="stmt" count="1"/>
    <line num="7" type="stmt" count="1"/>
    <line num="8" type="stmt" count="1"/>
    <line num="9" type="stmt" count="1"/>
  </file>
</coverage>
XML);

        $process = new Process(['php', 'scripts/check-coverage.php', $coverageFile, '80']);
        $process->run();

        unlink($coverageFile);

        self::assertFalse($process->isSuccessful(), $process->getOutput().$process->getErrorOutput());
        self::assertMatchesRegularExpression('/line:\s+100\.00%/', $process->getOutput());
        self::assertMatchesRegularExpression('/method:\s+70\.00%/', $process->getOutput());
        self::assertMatchesRegularExpression('/class:\s+100\.00%/', $process->getOutput());
    }

    public function test_it_passes_when_all_three_metrics_reach_the_threshold(): void
    {
        $coverageFile = tempnam(sys_get_temp_dir(), 'coverage-');

        if ($coverageFile === false) {
            self::fail('Could not create a temporary coverage file.');
        }

        file_put_contents($coverageFile, <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<coverage>
  <project>
    <metrics files="1" classes="1" methods="10" coveredmethods="9" statements="10" coveredstatements="9"/>
  </project>
  <file name="/var/www/html/app/Example.php">
    <class name="App\\Example" namespace="App">
      <metrics methods="10" coveredmethods="9" statements="10" coveredstatements="9"/>
    </class>
    <line num="1" type="stmt" count="1"/>
    <line num="2" type="stmt" count="1"/>
    <line num="3" type="stmt" count="1"/>
    <line num="4" type="stmt" count="1"/>
    <line num="5" type="stmt" count="1"/>
    <line num="6" type="stmt" count="1"/>
    <line num="7" type="stmt" count="1"/>
    <line num="8" type="stmt" count="1"/>
  </file>
</coverage>
XML);

        $process = new Process(['php', 'scripts/check-coverage.php', $coverageFile, '80']);
        $process->run();

        unlink($coverageFile);

        self::assertTrue($process->isSuccessful(), $process->getErrorOutput().$process->getOutput());
    }
}

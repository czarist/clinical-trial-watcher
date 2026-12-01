<?php

declare(strict_types=1);

$coverageFile = $argv[1] ?? 'storage/app/coverage.xml';
$minimum = (int) ($argv[2] ?? 80);

if (! is_file($coverageFile)) {
    fwrite(STDERR, "Coverage report not found: {$coverageFile}\n");
    exit(1);
}

$xml = simplexml_load_file($coverageFile);

if ($xml === false) {
    fwrite(STDERR, "Coverage report is not valid XML: {$coverageFile}\n");
    exit(1);
}

$rootMetrics = $xml->xpath('/coverage/project/metrics')[0] ?? null;

if (! $rootMetrics instanceof SimpleXMLElement) {
    fwrite(STDERR, "Coverage report has no project metrics: {$coverageFile}\n");
    exit(1);
}

$lineTotal = 0;
$lineCovered = 0;

foreach ($xml->xpath('//file/line[@type="stmt"]') as $lineMetric) {
    $lineTotal++;

    if ((int) $lineMetric['count'] > 0) {
        $lineCovered++;
    }
}

$methodTotal = (int) $rootMetrics['methods'];
$methodCovered = (int) $rootMetrics['coveredmethods'];

$classCoverage = [];

foreach ($xml->xpath('//file/class') as $classMetric) {
    $name = (string) $classMetric['name'];

    if ($name === '') {
        continue;
    }

    $metrics = $classMetric->xpath('./metrics')[0] ?? null;

    if (! $metrics instanceof SimpleXMLElement) {
        continue;
    }

    $covered = (int) $metrics['coveredmethods'] > 0
        || (int) $metrics['coveredstatements'] > 0;

    if (! array_key_exists($name, $classCoverage) || $covered) {
        $classCoverage[$name] = $covered;
    }
}

$classTotal = count($classCoverage);
$classCovered = count(array_filter($classCoverage));

$percentage = static fn (int $covered, int $total): float => $total === 0 ? 0.0 : ($covered / $total) * 100;

$line = $percentage($lineCovered, $lineTotal);
$method = $percentage($methodCovered, $methodTotal);
$class = $percentage($classCovered, $classTotal);

printf("Coverage thresholds (minimum %d%%):\n", $minimum);
printf("  line:   %5.2f%% (%d/%d)\n", $line, $lineCovered, $lineTotal);
printf("  method: %5.2f%% (%d/%d)\n", $method, $methodCovered, $methodTotal);
printf("  class:  %5.2f%% (%d/%d)\n", $class, $classCovered, $classTotal);

$summaryPath = getenv('GITHUB_STEP_SUMMARY');

if (is_string($summaryPath) && $summaryPath !== '') {
    $summary = sprintf(
        "## PHP coverage\n\n| Metric | Covered | Total | Coverage | Minimum |\n| --- | ---: | ---: | ---: | ---: |\n| Lines | %d | %d | %.2f%% | %d%% |\n| Methods | %d | %d | %.2f%% | %d%% |\n| Classes | %d | %d | %.2f%% | %d%% |\n",
        $lineCovered,
        $lineTotal,
        $line,
        $minimum,
        $methodCovered,
        $methodTotal,
        $method,
        $minimum,
        $classCovered,
        $classTotal,
        $class,
        $minimum,
    );

    file_put_contents($summaryPath, $summary, FILE_APPEND | LOCK_EX);
}

if ($line < $minimum || $method < $minimum || $class < $minimum) {
    exit(1);
}

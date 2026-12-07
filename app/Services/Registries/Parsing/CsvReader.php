<?php

declare(strict_types=1);

namespace App\Services\Registries\Parsing;

use App\Exceptions\RegistryRequestFailed;

/**
 * Reads a registry CSV export row by row as arrays keyed by the header, converting the file's
 * encoding (for example Shift_JIS or Big5) to UTF-8 and dropping a byte order mark.
 */
final readonly class CsvReader
{
    public function __construct(
        private string $encoding = 'UTF-8',
        private string $separator = ',',
    ) {}

    /**
     * @param  int  $headerRows  lines of header: with more than one, the last line names the columns and
     *                           the lines above it label groups of columns (see groupedHeader())
     * @return \Generator<int, array<string, string|null>> rows keyed by header, numbered from 0
     */
    public function rows(string $path, int $headerRows = 1): \Generator
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RegistryRequestFailed("Could not open {$path}.");
        }

        // Skip a UTF-8 byte order mark before parsing, so a quoted first header is read correctly.
        if (fread($handle, 3) !== "\u{FEFF}") {
            rewind($handle);
        }

        try {
            $header = null;
            $headerLines = [];
            $index = 0;

            while (($fields = fgetcsv($handle, null, $this->separator, '"', '')) !== false) {
                $fields = array_map($this->clean(...), $fields);

                if ($header === null) {
                    $headerLines[] = array_map(static fn (?string $name): string => (string) $name, $fields);

                    if (count($headerLines) >= max(1, $headerRows)) {
                        $header = count($headerLines) === 1 ? $headerLines[0] : self::groupedHeader($headerLines);
                    }

                    continue;
                }

                if ($fields === [null]) {
                    continue;
                }

                $width = count($header);

                yield $index++ => array_combine($header, array_pad(array_slice($fields, 0, $width), $width, null));
            }
        } finally {
            fclose($handle);
        }
    }

    /**
     * Unique column names from a header of several lines. The last line names the columns; each line
     * above it labels a group that runs from its cell to the next labelled cell. A name used by more
     * than one column is prefixed with its groups ("Funding Source: Organization"), a name still
     * repeated gets " (2)", " (3)"... and a column without a name is called "Column <number>".
     *
     * @param  non-empty-list<list<string>>  $lines
     * @return list<string>
     */
    public static function groupedHeader(array $lines): array
    {
        $names = array_pop($lines);
        $groups = array_fill(0, count($names), []);

        foreach ($lines as $line) {
            $label = '';

            foreach (array_keys($names) as $column) {
                $label = ($line[$column] ?? '') !== '' ? $line[$column] : $label;

                if ($label !== '') {
                    $groups[$column][] = $label;
                }
            }
        }

        $counts = array_count_values(array_filter($names, static fn (string $name): bool => $name !== ''));
        $header = [];
        $seen = [];

        foreach ($names as $column => $name) {
            $name = match (true) {
                $name === '' => 'Column '.($column + 1),
                $counts[$name] > 1 && $groups[$column] !== [] => implode(': ', [...$groups[$column], $name]),
                default => $name,
            };
            $seen[$name] = ($seen[$name] ?? 0) + 1;
            $header[] = $seen[$name] > 1 ? $name.' ('.$seen[$name].')' : $name;
        }

        return $header;
    }

    private function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (strtoupper($this->encoding) !== 'UTF-8') {
            $value = (string) mb_convert_encoding($value, 'UTF-8', $this->encoding);
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}

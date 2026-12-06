<?php

declare(strict_types=1);

namespace App\Services\Registries\Parsing;

/**
 * Extracts the text of a PDF keeping its layout, so tables can be split into columns.
 */
interface PdfTextExtractor
{
    /**
     * @param  int|null  $fixedPitch  character width in points: text is placed at its x position
     *                                divided by the pitch, so columns sit at the same offsets on
     *                                every page; null lets each page's layout set the spacing
     *
     * @throws \RuntimeException when the file is not a readable PDF
     */
    public function extract(string $path, ?int $fixedPitch = null): string;
}

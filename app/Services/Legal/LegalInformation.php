<?php

declare(strict_types=1);

namespace App\Services\Legal;

use Illuminate\Contracts\Config\Repository as Config;

/**
 * The public facts the terms of use, privacy policy and cookie policy are built from: who
 * runs the service, the version of the documents and whether a lawyer reviewed them.
 */
final readonly class LegalInformation
{
    public function __construct(private Config $config) {}

    /** The version new accounts accept. */
    public function version(): string
    {
        return (string) $this->config->get('legal.version');
    }

    /**
     * @return array{version: string, reviewed: bool, minimum_age: int, app_name: string, operator: array<string, ?string>}
     */
    public function toArray(): array
    {
        $operator = [];

        foreach ((array) $this->config->get('legal.operator', []) as $field => $value) {
            $text = is_string($value) ? trim($value) : '';
            $operator[(string) $field] = $text === '' ? null : $text;
        }

        return [
            'version' => $this->version(),
            'reviewed' => (bool) $this->config->get('legal.reviewed', false),
            'minimum_age' => (int) $this->config->get('legal.minimum_age', 18),
            'app_name' => (string) $this->config->get('app.name'),
            'operator' => $operator,
        ];
    }
}

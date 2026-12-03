<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class PublicSiteTest extends TestCase
{
    public function test_visitors_see_the_registries_studies_come_from_with_public_fields_only(): void
    {
        config([
            'registries.options.mfds.service_key' => '',
            'registries.options.nci_cts.api_key' => 'a-secret-key',
            'registries.permissions.hra' => false,
        ]);

        $response = $this->getJson('/api/registries')->assertOk();
        $sources = collect($response->json('data'))->keyBy('key');

        $this->assertSame('ClinicalTrials.gov', $sources['clinicaltrials_gov']['name']);
        $this->assertSame(['key', 'name', 'terms_url', 'licence', 'attribution', 'commercial_use'], array_keys($sources['clinicaltrials_gov']));
        $this->assertFalse($sources['rebec']['commercial_use']);
        $this->assertTrue($sources->has('nci_cts'));

        // Registries waiting for a key or a written permission are not presented as sources.
        $this->assertFalse($sources->has('mfds'));
        $this->assertFalse($sources->has('hra'));
        $this->assertStringNotContainsString('a-secret-key', $response->getContent() ?: '');
    }

    public function test_visitors_read_the_details_the_legal_documents_are_built_from(): void
    {
        config([
            'legal.version' => '2030-01-01',
            'legal.reviewed' => false,
            'legal.operator.name' => ' Example Operator Ltd ',
            'legal.operator.privacy_email' => '',
        ]);

        $this->getJson('/api/legal')
            ->assertOk()
            ->assertJsonPath('data.version', '2030-01-01')
            ->assertJsonPath('data.reviewed', false)
            ->assertJsonPath('data.minimum_age', 18)
            ->assertJsonPath('data.operator.name', 'Example Operator Ltd')
            ->assertJsonPath('data.operator.privacy_email', null);
    }
}

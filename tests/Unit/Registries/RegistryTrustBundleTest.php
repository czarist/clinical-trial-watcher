<?php

declare(strict_types=1);

namespace Tests\Unit\Registries;

use App\Services\Registries\Fetching\RegistryTrustBundle;
use PHPUnit\Framework\TestCase;

final class RegistryTrustBundleTest extends TestCase
{
    private const string INTERMEDIATES = __DIR__.'/../../../resources/certificates/registry-intermediates.pem';

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = sys_get_temp_dir().'/trust-bundle-'.bin2hex(random_bytes(6));
        mkdir($this->directory);
        file_put_contents($this->directory.'/system.pem', "-----BEGIN CERTIFICATE-----\nROOT\n-----END CERTIFICATE-----\n");
    }

    protected function tearDown(): void
    {
        foreach (glob($this->directory.'/{,*/}*', GLOB_BRACE) ?: [] as $file) {
            is_file($file) && unlink($file);
        }

        foreach ([$this->directory.'/cache', $this->directory] as $directory) {
            is_dir($directory) && rmdir($directory);
        }

        parent::tearDown();
    }

    public function test_the_shipped_intermediate_is_a_parsable_ca_certificate(): void
    {
        $pem = (string) file_get_contents(self::INTERMEDIATES);
        $certificate = openssl_x509_parse($pem);

        $this->assertIsArray($certificate);
        $this->assertSame('Sectigo Public Server Authentication CA DV R36', $certificate['subject']['CN']);
        $this->assertSame('Sectigo Public Server Authentication Root R46', $certificate['issuer']['CN']);
        $this->assertStringContainsString('CA:TRUE', $certificate['extensions']['basicConstraints']);
        $this->assertSame(
            '8c54c334b66ba4e426772af4a3f9136c19a1aec729fdb28c535c07a5a4ef22e0',
            openssl_x509_fingerprint($pem, 'sha256'),
        );
    }

    public function test_the_bundle_holds_the_system_roots_and_the_intermediates(): void
    {
        $bundle = new RegistryTrustBundle(self::INTERMEDIATES, $this->directory.'/cache/bundle.pem', [$this->directory.'/system.pem']);

        $path = $bundle->verify();

        $this->assertSame($this->directory.'/cache/bundle.pem', $path);
        $content = (string) file_get_contents($path);
        $this->assertStringStartsWith("-----BEGIN CERTIFICATE-----\nROOT\n", $content);
        $this->assertStringContainsString((string) file_get_contents(self::INTERMEDIATES), $content);
        // Built once, then reused.
        $this->assertSame($path, $bundle->verify());
    }

    public function test_without_intermediates_the_default_trust_store_is_used(): void
    {
        $bundle = new RegistryTrustBundle($this->directory.'/missing.pem', $this->directory.'/cache/bundle.pem', [$this->directory.'/system.pem']);

        $this->assertTrue($bundle->verify());
        $this->assertFileDoesNotExist($this->directory.'/cache/bundle.pem');
    }
}

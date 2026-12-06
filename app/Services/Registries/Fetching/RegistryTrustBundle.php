<?php

declare(strict_types=1);

namespace App\Services\Registries\Fetching;

/**
 * Certificate bundle for registry requests: the system's trusted roots plus the public
 * intermediates some registry servers fail to send (resources/certificates). OpenSSL does
 * not fetch a missing intermediate, so without them a valid chain fails to verify.
 * Verification is never turned off: when the system bundle cannot be found, or there are
 * no intermediates, requests use the default trust store.
 */
final readonly class RegistryTrustBundle
{
    /**
     * @param  list<string>  $systemBundles  candidate paths of the system CA bundle, first readable wins
     */
    public function __construct(
        private string $intermediates,
        private string $target,
        private array $systemBundles = [],
    ) {}

    /** The `verify` option for the HTTP client: a bundle path, or true for the default trust store. */
    public function verify(): string|bool
    {
        $system = $this->systemBundle();

        if ($system === null || ! is_readable($this->intermediates)) {
            return true;
        }

        if (is_file($this->target)
            && filemtime($this->target) >= max((int) filemtime($system), (int) filemtime($this->intermediates))) {
            return $this->target;
        }

        $bundle = rtrim((string) file_get_contents($system))."\n".(string) file_get_contents($this->intermediates);
        $directory = dirname($this->target);

        if ((! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory))
            || @file_put_contents($this->target.'.tmp', $bundle) === false
            || ! @rename($this->target.'.tmp', $this->target)) {
            return true;
        }

        return $this->target;
    }

    private function systemBundle(): ?string
    {
        $locations = function_exists('openssl_get_cert_locations') ? openssl_get_cert_locations() : [];
        $candidates = [
            ...$this->systemBundles,
            (string) ini_get('curl.cainfo'),
            (string) ini_get('openssl.cafile'),
            (string) ($locations['default_cert_file'] ?? ''),
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
            '/etc/ssl/cert.pem',
        ];

        foreach ($candidates as $path) {
            if ($path !== '' && is_file($path) && is_readable($path) && filesize($path) > 0) {
                return $path;
            }
        }

        return null;
    }
}

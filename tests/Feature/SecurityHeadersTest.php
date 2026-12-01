<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\SetSecurityHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

final class SecurityHeadersTest extends TestCase
{
    public function test_api_responses_include_defensive_headers(): void
    {
        $response = $this->getJson('/api/plans');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_https_responses_include_hsts(): void
    {
        $request = Request::create('https://watcher.example/api/plans');
        $response = (new SetSecurityHeaders)->handle($request, fn (): Response => new Response('ok'));

        $this->assertSame('max-age=31536000; includeSubDomains', $response->headers->get('Strict-Transport-Security'));
    }
}

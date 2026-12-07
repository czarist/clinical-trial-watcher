<?php

declare(strict_types=1);

namespace Tests\Feature\Billing;

use App\Services\Billing\CashierSubscriptionGateway;
use App\Services\Billing\StripePrice;
use App\Services\Billing\SubscriptionGateway;
use Stripe\ApiRequestor;
use Stripe\HttpClient\ClientInterface;
use Tests\Fakes\FakeSubscriptionGateway;
use Tests\TestCase;

final class CreateTestPlanPricesTest extends TestCase
{
    private FakeSubscriptionGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cashier.secret' => 'sk_test_example']);
        $this->gateway = new FakeSubscriptionGateway;
        $this->app->instance(SubscriptionGateway::class, $this->gateway);
    }

    protected function tearDown(): void
    {
        ApiRequestor::setHttpClient(null);

        parent::tearDown();
    }

    public function test_it_creates_both_prices_once_and_prints_the_env_lines(): void
    {
        $this->artisan('billing:create-test-prices')
            ->expectsOutputToContain('Pro AI: price_clinical_trial_watcher_pro_ai_month_usd')
            ->expectsOutputToContain('STRIPE_PRICE_PRO_AI=price_clinical_trial_watcher_pro_ai_month_usd')
            ->expectsOutputToContain('STRIPE_PRICE_TEAM_AI=price_clinical_trial_watcher_team_ai_month_usd')
            ->assertSuccessful();

        $this->artisan('billing:create-test-prices')->assertSuccessful();

        // 1900 and 9900 cents, created on the first run only.
        $this->assertSame([['create-price', 1900, null], ['create-price', 9900, null]], $this->gateway->calls);
    }

    public function test_a_live_or_missing_key_is_refused_before_stripe_is_called(): void
    {
        foreach (['sk_live_example', 'rk_live_example', ''] as $secret) {
            config(['cashier.secret' => $secret]);

            $this->artisan('billing:create-test-prices')->assertFailed();
        }

        $this->assertSame([], $this->gateway->calls);
    }

    public function test_an_existing_price_with_another_amount_is_reported(): void
    {
        $this->gateway->prices['clinical_trial_watcher_pro_ai_month_usd'] = new StripePrice('price_old', 1500, 'usd', 'month', 1, true);

        $this->artisan('billing:create-test-prices')
            ->expectsOutputToContain('does not charge 1900 cents in USD every month with tax inclusive')
            ->assertFailed();
    }

    public function test_an_existing_price_that_adds_tax_on_top_is_reported(): void
    {
        $this->gateway->prices['clinical_trial_watcher_pro_ai_month_usd'] = new StripePrice('price_exclusive', 1900, 'usd', 'month', 1, true, 'exclusive');

        $this->artisan('billing:create-test-prices')->assertFailed();
    }

    public function test_the_cashier_gateway_reuses_the_price_with_the_lookup_key_or_creates_it(): void
    {
        $client = new class implements ClientInterface
        {
            /** @var list<array{0: string, 1: string, 2: array<string, mixed>}> */
            public array $requests = [];

            /** @var list<array<string, mixed>> */
            public array $responses = [];

            public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
            {
                $this->requests[] = [$method, (string) parse_url($absUrl, PHP_URL_PATH), $params];

                return [json_encode(array_shift($this->responses), JSON_THROW_ON_ERROR), 200, []];
            }
        };
        ApiRequestor::setHttpClient($client);
        $price = ['object' => 'price', 'id' => 'price_new', 'unit_amount' => 1900, 'currency' => 'usd', 'active' => true, 'tax_behavior' => 'inclusive', 'recurring' => ['interval' => 'month', 'interval_count' => 1]];
        $client->responses = [
            ['object' => 'list', 'data' => []],
            ['object' => 'product', 'id' => 'prod_new'],
            $price,
            ['object' => 'list', 'data' => [$price]],
        ];
        $gateway = new CashierSubscriptionGateway('default');

        $created = $gateway->ensureRecurringPrice('ctw_pro_ai', 'Pro AI', 1900, 'usd', 'month', 'inclusive');
        $reused = $gateway->ensureRecurringPrice('ctw_pro_ai', 'Pro AI', 1900, 'usd', 'month', 'inclusive');

        $this->assertEquals(new StripePrice('price_new', 1900, 'usd', 'month', 1, true, 'inclusive'), $created);
        $this->assertEquals($created, $reused);
        $this->assertSame(['/v1/prices', '/v1/products', '/v1/prices', '/v1/prices'], array_column($client->requests, 1));
        $this->assertSame(['ctw_pro_ai'], $client->requests[0][2]['lookup_keys']);
        $this->assertSame(['product' => 'prod_new', 'unit_amount' => 1900, 'currency' => 'usd', 'recurring' => ['interval' => 'month'], 'lookup_key' => 'ctw_pro_ai', 'tax_behavior' => 'inclusive'], $client->requests[2][2]);
        $this->assertSame('GET', strtoupper($client->requests[3][0]));
    }
}

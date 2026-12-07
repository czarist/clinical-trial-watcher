<?php

declare(strict_types=1);

namespace Tests\Feature\Billing;

use App\Models\Plan;
use App\Models\User;
use App\Providers\AppServiceProvider;
use App\Services\Billing\CashierSubscriptionGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Cashier\Cashier;
use Stripe\ApiRequestor;
use Stripe\HttpClient\ClientInterface;
use Tests\TestCase;

final class AutomaticTaxTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Cashier::$calculatesTaxes = false;
        ApiRequestor::setHttpClient(null);

        parent::tearDown();
    }

    public function test_the_setting_turns_on_cashier_tax_calculation(): void
    {
        config(['billing.automatic_tax' => false]);
        (new AppServiceProvider($this->app))->boot();
        $this->assertFalse(Cashier::$calculatesTaxes);

        config(['billing.automatic_tax' => true]);
        (new AppServiceProvider($this->app))->boot();
        $this->assertTrue(Cashier::$calculatesTaxes);
    }

    public function test_checkout_asks_stripe_for_tax_only_when_it_is_turned_on(): void
    {
        $this->assertArrayNotHasKey('automatic_tax', $this->checkoutRequest());

        Cashier::calculateTaxes();
        $session = $this->checkoutRequest();

        $this->assertSame('true', (string) $session['automatic_tax']['enabled']);
        $this->assertSame('true', (string) $session['tax_id_collection']['enabled']);
        $this->assertSame('required', $session['billing_address_collection']);
        $this->assertSame('auto', $session['customer_update']['address']);
        $this->assertSame('auto', $session['customer_update']['name']);
    }

    /**
     * Parameters of the Checkout Session request sent to Stripe.
     *
     * @return array<string, mixed>
     */
    private function checkoutRequest(): array
    {
        $client = new class implements ClientInterface
        {
            /** @var array<string, array<string, mixed>> */
            public array $requests = [];

            public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
            {
                $path = (string) parse_url($absUrl, PHP_URL_PATH);
                $this->requests[$path] = $params;
                $body = str_starts_with($path, '/v1/customers/')
                    ? ['object' => 'customer', 'id' => 'cus_tax']
                    : ['object' => 'checkout.session', 'id' => 'cs_test_tax', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_tax'];

                return [json_encode($body, JSON_THROW_ON_ERROR), 200, []];
            }
        };
        ApiRequestor::setHttpClient($client);
        // CI has no Stripe key; any key works because the client above answers every request.
        config(['cashier.secret' => 'sk_test_automatic_tax']);
        $user = User::factory()->create(['stripe_id' => 'cus_tax']);
        $plan = Plan::query()->where('name', Plan::PRO_AI)->first() ?? Plan::factory()->create(['name' => Plan::PRO_AI, 'stripe_price_id' => 'price_tax']);

        $url = (new CashierSubscriptionGateway('default'))->checkoutUrl($user, $plan, 0, 'https://app.test/ok', 'https://app.test/cancel');

        $this->assertSame('https://checkout.stripe.com/c/pay/cs_test_tax', $url);

        return $client->requests['/v1/checkout/sessions'];
    }
}

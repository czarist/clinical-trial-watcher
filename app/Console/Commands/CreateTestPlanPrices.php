<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Billing\SubscriptionGateway;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Throwable;

/**
 * Creates the products and monthly prices of the paid plans in a Stripe sandbox, once:
 * each price has a lookup key, so running the command again returns the same prices.
 * Refuses a live key. Prints the .env lines to set; it does not write .env.
 */
final class CreateTestPlanPrices extends Command
{
    private const string LOOKUP_PREFIX = 'clinical_trial_watcher';

    protected $signature = 'billing:create-test-prices';

    protected $description = 'Create the Pro AI and Team AI prices in a Stripe sandbox (test keys only)';

    public function handle(SubscriptionGateway $gateway): int
    {
        $secret = (string) config('cashier.secret');

        if (preg_match('/^(sk|rk)_test_/', $secret) !== 1) {
            $this->error($secret === ''
                ? 'Set STRIPE_SECRET to a sandbox (test mode) secret key first.'
                : 'STRIPE_SECRET is not a test key. This command only creates prices in a Stripe sandbox; create live prices in the Stripe Dashboard.');

            return self::FAILURE;
        }

        $currency = (string) config('billing.currency');
        $interval = (string) config('billing.interval');
        $taxBehavior = (string) config('billing.tax_behavior');
        /** @var array<string, array{price: float, stripe_price: string|null}> $plans */
        $plans = (array) config('billing.plans', []);
        $lines = [];

        foreach ($plans as $name => $settings) {
            $lookupKey = self::LOOKUP_PREFIX.'_'.Str::snake(Str::lower($name)).'_'.$interval.'_'.$currency;
            $amount = (int) round($settings['price'] * 100);

            try {
                $price = $gateway->ensureRecurringPrice($lookupKey, $name, $amount, $currency, $interval, $taxBehavior);
            } catch (Throwable $exception) {
                $this->error("{$name}: Stripe could not be reached: {$exception->getMessage()}");

                return self::FAILURE;
            }

            if ($price->unitAmount !== $amount || $price->currency !== $currency || $price->interval !== $interval || ($price->taxBehavior !== null && $price->taxBehavior !== $taxBehavior)) {
                $this->error("{$name}: the sandbox price {$price->id} with lookup key {$lookupKey} does not charge {$amount} cents in ".Str::upper($currency)." every {$interval} with tax {$taxBehavior}; archive it in the Stripe Dashboard and run this command again.");

                return self::FAILURE;
            }

            $this->info("{$name}: {$price->id} ({$lookupKey}).");
            $lines[] = 'STRIPE_PRICE_'.Str::upper(Str::snake(Str::lower($name))).'='.$price->id;
        }

        $this->newLine();
        $this->line('Set in .env, then run php artisan billing:check-prices:');
        $this->newLine();

        foreach ($lines as $line) {
            $this->line($line);
        }

        return self::SUCCESS;
    }
}

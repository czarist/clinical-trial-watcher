<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Models\Plan;
use App\Models\User;
use Laravel\Cashier\Cashier;
use Stripe\Price;

/**
 * Stripe subscriptions through Laravel Cashier.
 */
final readonly class CashierSubscriptionGateway implements SubscriptionGateway
{
    public function __construct(private string $subscriptionType) {}

    #[\Override]
    public function checkoutUrl(User $user, Plan $plan, int $trialDays, string $successUrl, string $cancelUrl): string
    {
        $builder = $user->newSubscription($this->subscriptionType, (string) $plan->stripe_price_id);

        if ($trialDays > 0) {
            $builder->trialDays($trialDays);
        }

        $options = [
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'metadata' => ['plan_id' => (string) $plan->id],
        ];

        // With Stripe Tax, the address entered at checkout is saved on the existing customer:
        // Stripe needs it there to calculate tax on the renewals.
        if (Cashier::$calculatesTaxes) {
            $options['customer_update'] = ['address' => 'auto'];
        }

        return $builder->checkout($options)->asStripeCheckoutSession()->url;
    }

    #[\Override]
    public function swap(User $user, Plan $plan): void
    {
        $user->subscription($this->subscriptionType)?->swap((string) $plan->stripe_price_id);
    }

    #[\Override]
    public function cancel(User $user): void
    {
        $user->subscription($this->subscriptionType)?->cancel();
    }

    #[\Override]
    public function resume(User $user): void
    {
        $user->subscription($this->subscriptionType)?->resume();
    }

    #[\Override]
    public function portalUrl(User $user, string $returnUrl): string
    {
        return $user->billingPortalUrl($returnUrl);
    }

    #[\Override]
    public function price(string $priceId): StripePrice
    {
        return self::toPrice(Cashier::stripe()->prices->retrieve($priceId));
    }

    #[\Override]
    public function ensureRecurringPrice(string $lookupKey, string $productName, int $unitAmount, string $currency, string $interval, string $taxBehavior): StripePrice
    {
        $stripe = Cashier::stripe();
        $existing = $stripe->prices->all(['lookup_keys' => [$lookupKey], 'active' => true, 'limit' => 1])->data[0] ?? null;

        if ($existing !== null) {
            return self::toPrice($existing);
        }

        $product = $stripe->products->create(['name' => $productName]);

        return self::toPrice($stripe->prices->create([
            'product' => $product->id,
            'unit_amount' => $unitAmount,
            'currency' => $currency,
            'recurring' => ['interval' => $interval],
            'lookup_key' => $lookupKey,
            'tax_behavior' => $taxBehavior,
        ]));
    }

    private static function toPrice(Price $price): StripePrice
    {
        return new StripePrice(
            id: $price->id,
            unitAmount: $price->unit_amount,
            currency: $price->currency,
            interval: $price->recurring?->interval,
            intervalCount: (int) ($price->recurring?->interval_count ?? 1),
            active: (bool) $price->active,
            taxBehavior: $price->tax_behavior,
        );
    }
}

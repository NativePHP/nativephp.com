<?php

namespace App\Livewire;

use App\Enums\Subscription;
use App\Models\User;
use App\Notifications\ClaimAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Cashier\Cashier;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class MobilePricing extends Component
{
    #[Url]
    public string $interval = 'month';

    /** @var array{amount_due: string|null, raw_amount_due: int|null, new_charge: string, is_prorated: bool, credit: string|null, remaining_credit: string|null, proration_pending: bool}|null */
    public ?array $upgradePreview = null;

    #[Locked]
    public $user;

    public function mount(): void
    {
        if (request()->has('email')) {
            $this->user = $this->findOrCreateUser(request()->query('email'));
        }
    }

    #[On('purchase-request-submitted')]
    public function handlePurchaseRequest(array $data)
    {
        if (! $this->user) {
            $user = $this->findOrCreateUser($data['email']);
        }

        return $this->createCheckoutSession($data['plan'], $this->user ?? $user);
    }

    public function createCheckoutSession(?string $plan, ?User $user = null)
    {
        // This method is somehow getting called without a plan being passed in.
        // Not sure how (probably folks hacking or a bot thing),
        // but we will just return early when this happens.
        if (! $plan) {
            return;
        }

        // If a user isn't passed into this method, Livewire will instantiate
        // a new User. So we need to check that the user exists before using it,
        // and then use the authenticated user as a fallback.
        $user = $user?->exists ? $user : Auth::user();

        if (! $user) {
            Log::error('Failed to create checkout session. User does not exist and user is not authenticated.');

            return;
        }

        if (! ($subscription = Subscription::tryFrom($plan))) {
            Log::error('Failed to create checkout session. Invalid subscription plan name provided.');

            return;
        }

        if ($this->hasActivePaidSubscription($user)) {
            Log::warning('Blocked checkout session for a user who already has an active paid subscription.', [
                'user_id' => $user->id,
            ]);

            $message = 'This account already has an active subscription. Manage it from your dashboard.';

            return Auth::id() === $user->id
                ? redirect(route('dashboard'))->with('message', $message)
                : redirect(route('login'))->with('message', $message);
        }

        // Cancel any comped subscription before creating a new paid one
        if ($user->hasCompedSubscription()) {
            $user->subscription('default')->cancelNow();
        }

        $user->createOrGetStripeCustomer();

        $checkout = $user
            ->newSubscription('default', $subscription->stripePriceId(forceEap: $user->isEapCustomer(), interval: $this->interval))
            ->allowPromotionCodes()
            ->checkout([
                'success_url' => $this->successUrl(),
                'cancel_url' => route('pricing'),
                'consent_collection' => [
                    'terms_of_service' => 'required',
                ],
                'customer_update' => [
                    'name' => 'auto',
                    'address' => 'auto',
                ],
                'tax_id_collection' => [
                    'enabled' => true,
                ],
            ]);

        return redirect($checkout->url);
    }

    public function previewUpgrade(): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $subscription = $user->subscription('default');

        if (! $subscription || ! $subscription->active()) {
            return;
        }

        // Canceled-in-grace subscriptions have no upcoming invoice in Stripe,
        // so previewInvoice() returns null. Stripe still prorates correctly on
        // confirm via swapAndInvoice — we just show a degraded preview here.
        if ($subscription->canceled() && $subscription->onGracePeriod()) {
            $this->upgradePreview = $this->buildDegradedUpgradePreview($user);

            return;
        }

        $newPriceId = Subscription::Max->stripePriceId(forceEap: $user->isEapCustomer(), interval: $this->interval);

        try {
            $invoice = $subscription->previewInvoice($newPriceId);

            if (! $invoice) {
                $this->upgradePreview = null;

                return;
            }

            $currency = $invoice->asStripeInvoice()->currency;
            $newPlanCharge = 0;
            $prorationCredit = 0;
            $prorationCharge = 0;

            foreach ($invoice->invoiceLineItems() as $item) {
                $raw = $item->asStripeInvoiceLineItem();

                if (! $item->isProration()) {
                    $newPlanCharge += $raw->amount;
                } elseif ($raw->amount < 0) {
                    $prorationCredit += abs($raw->amount);
                } else {
                    $prorationCharge += $raw->amount;
                }
            }

            $displayedCharge = $prorationCharge ?: $newPlanCharge;
            $amountDue = max(0, $displayedCharge - $prorationCredit);
            $remainingCredit = max(0, $prorationCredit - $displayedCharge);

            $this->upgradePreview = [
                'amount_due' => Cashier::formatAmount($amountDue, $currency),
                'raw_amount_due' => $amountDue,
                'new_charge' => Cashier::formatAmount($displayedCharge, $currency),
                'is_prorated' => $prorationCharge > 0,
                'credit' => $prorationCredit > 0 ? Cashier::formatAmount($prorationCredit, $currency) : null,
                'remaining_credit' => $remainingCredit > 0 ? Cashier::formatAmount($remainingCredit, $currency) : null,
                'proration_pending' => false,
            ];
        } catch (\Throwable $e) {
            Log::error('Failed to preview upgrade invoice', ['error' => $e->getMessage()]);
            $this->upgradePreview = null;
        }
    }

    /**
     * @return array{amount_due: null, raw_amount_due: null, new_charge: string, is_prorated: bool, credit: null, remaining_credit: null, proration_pending: true}
     */
    private function buildDegradedUpgradePreview(User $user): array
    {
        if ($this->interval === 'year') {
            $newCharge = $user->isEapCustomer()
                ? config('subscriptions.plans.max.eap_price_yearly')
                : config('subscriptions.plans.max.price_yearly');
        } else {
            $newCharge = config('subscriptions.plans.max.price_monthly');
        }

        $newChargeInCents = (int) ($newCharge * 100);

        return [
            'amount_due' => null,
            'raw_amount_due' => null,
            'new_charge' => Cashier::formatAmount($newChargeInCents),
            'is_prorated' => true,
            'credit' => null,
            'remaining_credit' => null,
            'proration_pending' => true,
        ];
    }

    public function upgradeSubscription(): mixed
    {
        $user = Auth::user();

        if (! $user) {
            Log::error('Failed to upgrade subscription. User is not authenticated.');

            return null;
        }

        $subscription = $user->subscription('default');

        if (! $subscription || ! $subscription->active()) {
            Log::error('Failed to upgrade subscription. No active subscription found.');

            return null;
        }

        $newPriceId = Subscription::Max->stripePriceId(forceEap: $user->isEapCustomer(), interval: $this->interval);

        $subscription->skipTrial()->swapAndInvoice($newPriceId);

        return redirect(route('dashboard'))->with('success', 'Your subscription has been upgraded to Ultra!');
    }

    /**
     * Comped subscriptions are replaced at checkout, so only paid ones block a new checkout.
     */
    private function hasActivePaidSubscription(User $user): bool
    {
        $subscription = $user->subscription('default');

        return $subscription && $subscription->active() && ! $user->hasCompedSubscription();
    }

    private function findOrCreateUser(string $email): User
    {
        Validator::validate(['email' => $email], [
            'email' => 'required|email|max:255',
        ]);

        $user = User::firstOrCreate([
            'email' => $email,
        ], [
            'password' => Hash::make(Str::random(72)),
        ]);

        if ($user->wasRecentlyCreated) {
            $user->notify(new ClaimAccount(
                Password::broker()->createToken($user)
            ));
        }

        return $user;
    }

    private function successUrl(): string
    {
        // This is a hack to get the route() function to work. If you try
        // to pass {CHECKOUT_SESSION_ID} to the route function, it will
        // throw an error.
        return Str::replace(
            'abc',
            '{CHECKOUT_SESSION_ID}',
            route('order.success', ['checkoutSessionId' => 'abc'])
        );
    }

    public function render()
    {
        $hasExistingSubscription = false;
        $currentPlanName = null;
        $isAlreadyUltra = false;
        $isEapCustomer = false;
        $eapYearlyPrice = null;
        $eapDiscountPercent = null;
        $eapSavingsVsMonthly = null;
        $regularYearlyPrice = config('subscriptions.plans.max.price_yearly');

        if ($user = Auth::user()) {
            $isEapCustomer = $user->isEapCustomer();

            if ($isEapCustomer) {
                $eapYearlyPrice = config('subscriptions.plans.max.eap_price_yearly');
                $eapDiscountPercent = (int) round((1 - $eapYearlyPrice / $regularYearlyPrice) * 100);
                $eapSavingsVsMonthly = (config('subscriptions.plans.max.price_monthly') * 12) - $eapYearlyPrice;
            }

            $subscription = $user->subscription('default');

            if ($subscription && $subscription->active() && ! $user->hasCompedSubscription()) {
                $hasExistingSubscription = true;
                $isAlreadyUltra = $user->hasActiveUltraSubscription();

                try {
                    $currentPlanName = Subscription::fromStripePriceId(
                        $subscription->items->first()?->stripe_price ?? $subscription->stripe_price
                    )->name();
                } catch (\Exception $e) {
                    $currentPlanName = 'your current plan';
                }
            }
        }

        return view('livewire.mobile-pricing', [
            'hasExistingSubscription' => $hasExistingSubscription,
            'currentPlanName' => $currentPlanName,
            'isAlreadyUltra' => $isAlreadyUltra,
            'isEapCustomer' => $isEapCustomer,
            'eapYearlyPrice' => $eapYearlyPrice,
            'eapDiscountPercent' => $eapDiscountPercent,
            'eapSavingsVsMonthly' => $eapSavingsVsMonthly,
            'regularYearlyPrice' => $regularYearlyPrice,
        ]);
    }
}

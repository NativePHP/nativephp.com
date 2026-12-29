<?php

namespace App\Jobs;

use App\Enums\PayoutStatus;
use App\Enums\PriceTier;
use App\Enums\Subscription;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\License;
use App\Models\Plugin;
use App\Models\PluginBundle;
use App\Models\PluginLicense;
use App\Models\PluginPayout;
use App\Models\PluginPrice;
use App\Models\Product;
use App\Models\ProductLicense;
use App\Models\User;
use App\Notifications\PluginSaleCompleted;
use App\Notifications\PurchaseReceipt;
use App\Notifications\UltraSubscriptionStarted;
use App\Support\GitHubOAuth;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\SubscriptionItem;
use RuntimeException;
use Stripe\Invoice;
use Stripe\StripeObject;
use Stripe\Subscription as StripeSubscription;
use UnexpectedValueException;

class HandleInvoicePaidJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $maxExceptions = 1;

    private ?string $paymentIntentId = null;

    public function __construct(public Invoice $invoice) {}

    public function handle(): void
    {
        Log::info('HandleInvoicePaidJob started', [
            'invoice_id' => $this->invoice->id,
            'billing_reason' => $this->invoice->billing_reason,
            'metadata' => (array) $this->invoice->metadata,
        ]);

        match ($this->invoice->billing_reason) {
            Invoice::BILLING_REASON_SUBSCRIPTION_CREATE => $this->handleSubscriptionCreated(),
            Invoice::BILLING_REASON_SUBSCRIPTION_UPDATE => $this->handleSubscriptionUpdate(),
            Invoice::BILLING_REASON_SUBSCRIPTION_CYCLE => $this->handleSubscriptionRenewal(),
            Invoice::BILLING_REASON_MANUAL => $this->handleManualInvoice(),
            default => null,
        };
    }

    private function handleSubscriptionUpdate(): void
    {
        Log::info('HandleInvoicePaidJob: subscription update invoice received, no license action needed.', [
            'invoice_id' => $this->invoice->id,
        ]);

        $this->updateSubscriptionPricePaid();
    }

    private function handleSubscriptionCreated(): void
    {
        $this->notifyUltraSubscriber();

        // Get the subscription to check for renewal metadata
        $subscription = Cashier::stripe()->subscriptions->retrieve($this->subscriptionId());

        // Check if this is our "renewal" process (new subscription for existing legacy license)
        $isRenewal = isset($subscription->metadata['renewal']) && $subscription->metadata['renewal'] === 'true';
        $licenseKey = $subscription->metadata['license_key'] ?? null;
        $licenseId = $subscription->metadata['license_id'] ?? null;

        if ($isRenewal && $licenseKey && $licenseId) {
            $this->handleLegacyLicenseRenewal($subscription, $licenseKey, $licenseId);
            $this->updateSubscriptionPricePaid();

            return;
        }

        $this->updateSubscriptionPricePaid();
    }

    private function handleLegacyLicenseRenewal($subscription, string $licenseKey, string $licenseId): void
    {
        $user = $this->billable();

        // Find the existing legacy license
        $license = License::where('id', $licenseId)
            ->where('key', $licenseKey)
            ->where('user_id', $user->id) // Ensure user owns the license
            ->first();

        if (! $license) {
            logger('Legacy license renewal failed - license not found', [
                'license_key' => $licenseKey,
                'license_id' => $licenseId,
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
            ]);

            return;
        }

        // Get the subscription item
        if (blank($subscriptionItemId = $this->subscriptionItemId($this->findPlanLineItem()))) {
            throw new UnexpectedValueException('Failed to retrieve the Stripe subscription item id from invoice lines.');
        }

        $subscriptionItemModel = SubscriptionItem::query()->where('stripe_id', $subscriptionItemId)->firstOrFail();

        // Calculate new expiry date from subscription period end
        $newExpiryDate = $this->currentPeriodEnd($subscription);

        // Link the subscription to the existing license (expiry will be updated by Anystack job)
        $license->update([
            'subscription_item_id' => $subscriptionItemModel->id,
        ]);

        // Update the Anystack license expiry date (which will also update the database on success)
        dispatch(new UpdateAnystackLicenseExpiryJob($license, $newExpiryDate));

        logger('Legacy license renewal completed', [
            'license_id' => $license->id,
            'license_key' => $license->key,
            'user_id' => $user->id,
            'subscription_item_id' => $subscriptionItemModel->id,
            'subscription_id' => $subscription->id,
            'old_expiry' => $license->getOriginal('expires_at'),
            'new_expiry' => $newExpiryDate,
        ]);
    }

    private function handleSubscriptionRenewal(): void
    {
        // Get the subscription item ID from the invoice line
        if (blank($subscriptionItemId = $this->subscriptionItemId($this->findPlanLineItem()))) {
            throw new UnexpectedValueException('Failed to retrieve the Stripe subscription item id from invoice lines.');
        }

        // Find the subscription item model
        $subscriptionItemModel = SubscriptionItem::query()->where('stripe_id', $subscriptionItemId)->firstOrFail();

        // Find the license associated with this subscription item
        $license = License::query()->whereBelongsTo($subscriptionItemModel)->first();

        if (! $license) {
            return;
        }

        // Get the subscription to find the current period end
        $subscription = Cashier::stripe()->subscriptions->retrieve($this->subscriptionId());

        // Update the license expiry date to match the subscription's current period end
        $newExpiryDate = $this->currentPeriodEnd($subscription);

        // Update the Anystack license expiry date (which will also update the database on success)
        dispatch(new UpdateAnystackLicenseExpiryJob($license, $newExpiryDate));

        logger('License renewal processed', [
            'license_id' => $license->id,
            'license_key' => $license->key,
            'old_expiry' => $license->getOriginal('expires_at'),
            'new_expiry' => $newExpiryDate,
            'subscription_id' => $this->subscriptionId(),
            'invoice_id' => $this->invoice->id,
        ]);

        $this->updateSubscriptionPricePaid();
    }

    private function handleManualInvoice(): void
    {
        $metadata = $this->invoice->metadata->toArray();

        // Check for cart-based purchase first (new approach)
        if (! empty($metadata['cart_id'])) {
            $this->processCartPurchase($metadata['cart_id']);

            return;
        }

        // A product bought on its own, outside the cart (e.g. the Masterclass from /course)
        if (! empty($metadata['product_id'])) {
            $this->processProductPurchase($metadata['product_id']);

            return;
        }

        // Legacy: Only process if this is a plugin purchase (has plugin metadata)
        if (empty($metadata['plugin_ids']) && empty($metadata['bundle_ids'])) {
            return;
        }

        $user = $this->billable();

        Log::info('Processing manual invoice for plugin purchase (legacy metadata)', [
            'invoice_id' => $this->invoice->id,
            'user_id' => $user->id,
            'metadata' => $metadata,
        ]);

        // Handle bundle purchases
        if (! empty($metadata['bundle_ids'])) {
            $this->processPluginBundles($user, $metadata);
        }

        // Handle individual plugin purchases
        if (! empty($metadata['plugin_ids'])) {
            $this->processPluginPurchases($user, $metadata);
        }

        // Ensure user has a plugin license key
        $user->getPluginLicenseKey();

        // Notify developers of their sales
        $this->sendDeveloperSaleNotifications($this->invoice->id);

        // Thank the buyer for their purchase
        $user->notify(new PurchaseReceipt);
    }

    private function processCartPurchase(string $cartId): void
    {
        $cart = Cart::with([
            'items.plugin.developerAccount',
            'items.pluginPrice',
            'items.pluginBundle.plugins.developerAccount',
            'items.product',
        ])->find($cartId);

        if (! $cart) {
            Log::error('Cart not found for invoice', [
                'invoice_id' => $this->invoice->id,
                'cart_id' => $cartId,
            ]);

            return;
        }

        // Idempotency: skip if cart already completed
        if ($cart->isCompleted()) {
            Log::info('Cart already processed, skipping', [
                'invoice_id' => $this->invoice->id,
                'cart_id' => $cartId,
            ]);

            return;
        }

        $user = $cart->user;

        if (! $user) {
            Log::error('Cart has no associated user', [
                'invoice_id' => $this->invoice->id,
                'cart_id' => $cartId,
            ]);

            return;
        }

        $purchasedItems = $this->resolvePurchasedItems($cart);

        Log::info('Processing cart purchase from invoice', [
            'invoice_id' => $this->invoice->id,
            'cart_id' => $cartId,
            'user_id' => $user->id,
            'item_count' => $cart->items->count(),
            'purchased_item_count' => $purchasedItems->count(),
        ]);

        foreach ($purchasedItems as $item) {
            if ($item->isProduct()) {
                $this->processCartProductItem($user, $item);
            } elseif ($item->isBundle()) {
                $this->processCartBundleItem($user, $item);
            } else {
                $this->processCartPluginItem($user, $item);
            }
        }

        // Mark cart as completed
        $cart->markAsCompleted();

        // Ensure user has a plugin license key
        $user->getPluginLicenseKey();

        // Notify developers of their sales
        $this->sendDeveloperSaleNotifications($this->invoice->id);

        // Thank the buyer for their purchase
        $user->notify(new PurchaseReceipt);

        Log::info('Cart purchase completed', [
            'invoice_id' => $this->invoice->id,
            'cart_id' => $cartId,
            'user_id' => $user->id,
        ]);
    }

    private function processProductPurchase(string $productId): void
    {
        $product = Product::find($productId);

        if (! $product) {
            Log::error('Product not found for invoice', [
                'invoice_id' => $this->invoice->id,
                'product_id' => $productId,
            ]);

            return;
        }

        $user = $this->billable();

        // They have paid for it here, so make sure their cart cannot charge them for it again
        CartItem::query()
            ->where('product_id', $product->id)
            ->whereHas('cart', fn ($query) => $query->where('user_id', $user->id)->whereNull('completed_at'))
            ->delete();

        // Idempotency: a user can only hold one license per product
        if ($product->isOwnedBy($user)) {
            Log::info('Product already owned, skipping', [
                'invoice_id' => $this->invoice->id,
                'product_id' => $product->id,
                'user_id' => $user->id,
            ]);

            return;
        }

        $this->createProductLicense($user, $product, $this->invoice->total);

        // Thank the buyer for their purchase
        $user->notify(new PurchaseReceipt);

        Log::info('Product purchase completed', [
            'invoice_id' => $this->invoice->id,
            'product_id' => $product->id,
            'user_id' => $user->id,
        ]);
    }

    /**
     * Resolve which cart items were actually paid for in this invoice.
     *
     * The checkout session snapshots the purchased cart item IDs into the invoice
     * metadata. We grant licenses only for those items so that anything else sitting
     * in the cart at the time the payment is confirmed (e.g. items left over from an
     * earlier browsing session or a merged guest cart) is never licensed for free.
     */
    private function resolvePurchasedItems(Cart $cart): Collection
    {
        $snapshot = (string) ($this->invoice->metadata['cart_item_ids'] ?? '');

        if ($snapshot === '') {
            // Legacy checkout sessions created before purchased items were snapshotted
            // do not carry this metadata; fall back to the full cart for those.
            Log::warning('Invoice has no cart_item_ids snapshot, processing entire cart', [
                'invoice_id' => $this->invoice->id,
                'cart_id' => $cart->id,
            ]);

            return $cart->items;
        }

        $purchasedItemIds = array_filter(array_map('intval', explode(',', $snapshot)));

        return $cart->items->whereIn('id', $purchasedItemIds)->values();
    }

    private function processCartPluginItem(User $user, CartItem $item): void
    {
        $plugin = $item->plugin;

        if (! $plugin) {
            Log::warning('Plugin not found for cart item', ['cart_item_id' => $item->id]);

            return;
        }

        // Check if license already exists for this invoice + plugin
        if (PluginLicense::where('stripe_invoice_id', $this->invoice->id)
            ->where('plugin_id', $plugin->id)
            ->whereNull('plugin_bundle_id')
            ->exists()) {
            Log::info('License already exists for plugin', [
                'invoice_id' => $this->invoice->id,
                'plugin_id' => $plugin->id,
            ]);

            return;
        }

        $this->createPluginLicense($user, $plugin, $this->amountPaidFor($item), $item->pluginPrice?->tier);
    }

    /**
     * What the buyer paid for a plugin or bundle once any promotion code or coupon has come off.
     * Developers are paid their share of this rather than of the listed price, so it has to match the charge.
     *
     * Stripe reports the discount against each invoice line, which checkout names after the cart
     * item. If the item's line can't be found, the invoice's discount is shared out in proportion
     * to the listed price instead, rounded down so the payouts for one invoice can never add up
     * to more than was charged.
     */
    private function amountPaidFor(CartItem $item): int
    {
        $listedAmount = $item->getItemPrice();

        $invoiceDiscount = (int) collect($this->invoice->total_discount_amounts ?? [])->sum('amount');

        if ($invoiceDiscount <= 0) {
            return $listedAmount;
        }

        $line = collect($this->invoice->lines->data ?? [])->first(
            fn (StripeObject $line): bool => ($line->description ?? null) === $item->getItemName()
                && ($line->amount ?? null) === $listedAmount
        );

        if ($line) {
            $lineDiscount = (int) collect($line->discount_amounts ?? [])->sum('amount');

            return max(0, $listedAmount - $lineDiscount);
        }

        $subtotal = (int) ($this->invoice->subtotal ?? 0);

        if ($subtotal <= 0) {
            return $listedAmount;
        }

        Log::warning('Invoice line not found for discounted cart item; sharing the discount proportionally', [
            'invoice_id' => $this->invoice->id,
            'cart_item_id' => $item->id,
        ]);

        return intdiv($listedAmount * max(0, $subtotal - $invoiceDiscount), $subtotal);
    }

    private function processCartBundleItem(User $user, CartItem $item): void
    {
        $bundle = $item->pluginBundle;

        if (! $bundle) {
            Log::warning('Bundle not found for cart item', ['cart_item_id' => $item->id]);

            return;
        }

        // Load plugins with developer accounts if not already loaded
        $bundle->loadMissing('plugins.developerAccount');

        // Calculate proportional allocation based on what was paid for the bundle
        $allocations = $bundle->calculateProportionalAllocation($this->amountPaidFor($item));

        foreach ($bundle->plugins as $plugin) {
            // Check if license already exists for this invoice + plugin + bundle
            if (PluginLicense::where('stripe_invoice_id', $this->invoice->id)
                ->where('plugin_id', $plugin->id)
                ->where('plugin_bundle_id', $bundle->id)
                ->exists()) {
                continue;
            }

            $allocatedAmount = $allocations[$plugin->id] ?? 0;

            $this->createBundlePluginLicense($user, $plugin, $bundle, $allocatedAmount);
        }

        Log::info('Processed bundle from cart', [
            'invoice_id' => $this->invoice->id,
            'bundle_id' => $bundle->id,
            'bundle_name' => $bundle->name,
        ]);
    }

    private function processCartProductItem(User $user, CartItem $item): void
    {
        $product = $item->product;

        if (! $product) {
            Log::warning('Product not found for cart item', ['cart_item_id' => $item->id]);

            return;
        }

        // Check if license already exists for this invoice + product
        if (ProductLicense::where('stripe_invoice_id', $this->invoice->id)
            ->where('product_id', $product->id)
            ->exists()) {
            Log::info('License already exists for product', [
                'invoice_id' => $this->invoice->id,
                'product_id' => $product->id,
            ]);

            return;
        }

        $this->createProductLicense($user, $product, $item->product_price_at_addition);
    }

    private function createProductLicense(User $user, Product $product, int $amount): ProductLicense
    {
        $license = ProductLicense::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'stripe_invoice_id' => $this->invoice->id,
            'stripe_payment_intent_id' => $this->paymentIntentId(),
            'price_paid' => $amount,
            'currency' => strtoupper($this->invoice->currency),
            'purchased_at' => now(),
        ]);

        Log::info('Created product license from invoice', [
            'invoice_id' => $this->invoice->id,
            'license_id' => $license->id,
            'product_id' => $product->id,
        ]);

        // Auto-grant GitHub repo access if applicable
        if ($product->hasGitHubRepoAccess() && $user->github_username) {
            $this->grantProductGitHubAccess($user, $product);
        }

        return $license;
    }

    private function grantProductGitHubAccess(User $user, Product $product): void
    {
        $github = GitHubOAuth::make();
        $success = $github->inviteToRepo($product->github_repo, $user->github_username);

        if ($success) {
            // Update user's repo access timestamp based on the repo
            if ($product->github_repo === 'claude-code') {
                $user->update([
                    'claude_plugins_repo_access_granted_at' => now(),
                ]);
            }

            Log::info('Granted GitHub repo access for product purchase', [
                'user_id' => $user->id,
                'product_id' => $product->id,
                'github_repo' => $product->github_repo,
            ]);
        } else {
            Log::warning('Failed to grant GitHub repo access for product purchase', [
                'user_id' => $user->id,
                'product_id' => $product->id,
                'github_repo' => $product->github_repo,
            ]);
        }
    }

    private function processPluginPurchases(User $user, array $metadata): void
    {
        $pluginIds = array_filter(explode(',', $metadata['plugin_ids']));
        $priceIds = array_filter(explode(',', $metadata['price_ids'] ?? ''));

        // Get already processed plugin IDs for this invoice
        $alreadyProcessedPluginIds = PluginLicense::where('stripe_invoice_id', $this->invoice->id)
            ->whereNull('plugin_bundle_id')
            ->pluck('plugin_id')
            ->toArray();

        foreach ($pluginIds as $index => $pluginId) {
            if (in_array((int) $pluginId, $alreadyProcessedPluginIds)) {
                continue;
            }

            $plugin = Plugin::find($pluginId);

            if (! $plugin) {
                Log::warning('Plugin not found during invoice processing', ['plugin_id' => $pluginId]);

                continue;
            }

            $priceId = $priceIds[$index] ?? null;
            $price = $priceId ? PluginPrice::find($priceId) : $plugin->activePrice;
            $amount = $price ? $price->amount : 0;

            $this->createPluginLicense($user, $plugin, $amount);
        }
    }

    private function processPluginBundles(User $user, array $metadata): void
    {
        $bundleIds = array_filter(explode(',', $metadata['bundle_ids']));
        $bundlePluginIds = json_decode($metadata['bundle_plugin_ids'] ?? '{}', true);

        foreach ($bundleIds as $bundleId) {
            $bundle = PluginBundle::with(['plugins.developerAccount', 'plugins.activePrice'])
                ->find($bundleId);

            if (! $bundle) {
                Log::warning('Bundle not found during invoice processing', ['bundle_id' => $bundleId]);

                continue;
            }

            // Check if bundle already fully processed for this invoice
            $existingLicenseCount = PluginLicense::where('stripe_invoice_id', $this->invoice->id)
                ->where('plugin_bundle_id', $bundleId)
                ->count();

            if ($existingLicenseCount === $bundle->plugins->count()) {
                continue;
            }

            // Calculate proportional allocation for developer payouts
            $allocations = $bundle->calculateProportionalAllocation();

            foreach ($bundle->plugins as $plugin) {
                // Skip if license already exists for this plugin in this invoice
                if (PluginLicense::where('stripe_invoice_id', $this->invoice->id)
                    ->where('plugin_id', $plugin->id)
                    ->where('plugin_bundle_id', $bundleId)
                    ->exists()) {
                    continue;
                }

                $allocatedAmount = $allocations[$plugin->id] ?? 0;

                $this->createBundlePluginLicense($user, $plugin, $bundle, $allocatedAmount);
            }

            Log::info('Processed bundle from invoice', [
                'invoice_id' => $this->invoice->id,
                'bundle_id' => $bundleId,
                'bundle_name' => $bundle->name,
            ]);
        }
    }

    private function createPluginLicense(User $user, Plugin $plugin, int $amount, ?PriceTier $priceTier = null): PluginLicense
    {
        $license = PluginLicense::create([
            'user_id' => $user->id,
            'plugin_id' => $plugin->id,
            'stripe_invoice_id' => $this->invoice->id,
            'stripe_payment_intent_id' => $this->paymentIntentId(),
            'price_paid' => $amount,
            'price_tier' => $priceTier,
            'currency' => strtoupper($this->invoice->currency),
            'is_grandfathered' => false,
            'purchased_at' => now(),
        ]);

        $this->createPayoutForLicense($license, $plugin, $amount);

        Log::info('Created plugin license from invoice', [
            'invoice_id' => $this->invoice->id,
            'license_id' => $license->id,
            'plugin_id' => $plugin->id,
        ]);

        return $license;
    }

    private function createBundlePluginLicense(User $user, Plugin $plugin, PluginBundle $bundle, int $allocatedAmount): PluginLicense
    {
        $license = PluginLicense::create([
            'user_id' => $user->id,
            'plugin_id' => $plugin->id,
            'plugin_bundle_id' => $bundle->id,
            'stripe_invoice_id' => $this->invoice->id,
            'stripe_payment_intent_id' => $this->paymentIntentId(),
            'price_paid' => $allocatedAmount,
            'currency' => strtoupper($this->invoice->currency),
            'is_grandfathered' => false,
            'purchased_at' => now(),
        ]);

        $this->createPayoutForLicense($license, $plugin, $allocatedAmount);

        Log::info('Created bundle plugin license from invoice', [
            'invoice_id' => $this->invoice->id,
            'bundle_id' => $bundle->id,
            'plugin_id' => $plugin->id,
            'allocated_amount' => $allocatedAmount,
        ]);

        return $license;
    }

    /**
     * Payouts are 1:1 with paid sales. If the developer cannot yet receive payouts,
     * the payout is created as Held and promoted to Pending by the daily
     * payouts:process-eligible run once their Stripe Connect account is ready.
     * Sales at the Ultra price carry no platform fee.
     */
    private function createPayoutForLicense(PluginLicense $license, Plugin $plugin, int $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        if (! $plugin->developerAccount) {
            if (! $plugin->isOfficial()) {
                Log::warning('Paid third-party plugin sale has no developer account; payout not created', [
                    'invoice_id' => $this->invoice->id,
                    'license_id' => $license->id,
                    'plugin_id' => $plugin->id,
                ]);
            }

            return;
        }

        $split = PluginPayout::calculateSplit($amount, $plugin->developerAccount->platformFeePercentFor($license));

        PluginPayout::create([
            'plugin_license_id' => $license->id,
            'developer_account_id' => $plugin->developerAccount->id,
            'gross_amount' => $amount,
            'platform_fee' => $split['platform_fee'],
            'developer_amount' => $split['developer_amount'],
            'status' => $plugin->developerAccount->canReceivePayouts()
                ? PayoutStatus::Pending
                : PayoutStatus::Held,
            'eligible_for_payout_at' => now()->addDays(15),
        ]);
    }

    /**
     * Update the price paid on the local Cashier subscription from the invoice total.
     */
    private function updateSubscriptionPricePaid(): void
    {
        if (! $subscriptionId = $this->subscriptionId()) {
            return;
        }

        $subscription = \Laravel\Cashier\Subscription::where('stripe_id', $subscriptionId)->first();

        if ($subscription) {
            $invoiceTotal = $this->invoice->total ?? 0;

            $subscription->update([
                'price_paid' => max(0, $invoiceTotal),
            ]);
        }
    }

    /**
     * Find the plan line item from invoice lines, filtering out extra seat price items.
     */
    private function findPlanLineItem(): ?StripeObject
    {
        foreach ($this->invoice->lines->data as $line) {
            $priceId = $this->priceId($line);

            if ($priceId && Subscription::isExtraSeatPrice($priceId)) {
                continue;
            }

            return $line;
        }

        return null;
    }

    /**
     * The Stripe subscription this invoice bills for.
     *
     * The invoice comes from a webhook, in the shape of whichever API version the webhook endpoint
     * is set to. Stripe moved several invoice fields in its 2025-03-31 (Basil) version, so the
     * lookups below check the current location first and then the one older versions use.
     */
    private function subscriptionId(): ?string
    {
        return $this->invoice->parent->subscription_details->subscription
            ?? $this->invoice->subscription
            ?? null;
    }

    private function priceId(StripeObject $line): ?string
    {
        return $line->pricing->price_details->price
            ?? $line->price->id
            ?? null;
    }

    private function subscriptionItemId(?StripeObject $line): ?string
    {
        return $line->parent->subscription_item_details->subscription_item
            ?? $line->subscription_item
            ?? null;
    }

    /**
     * The payment intent that paid this invoice, which refunds and developer payouts depend on.
     *
     * Current API versions leave it off the invoice and list it under the invoice's payments,
     * which webhooks don't include. A lookup that fails is left to throw, so the job fails before
     * it creates a license that could be neither refunded nor paid out.
     */
    private function paymentIntentId(): ?string
    {
        if (isset($this->invoice->payment_intent)) {
            return $this->invoice->payment_intent;
        }

        if (($this->invoice->amount_paid ?? $this->invoice->total) <= 0) {
            return null;
        }

        if ($this->paymentIntentId) {
            return $this->paymentIntentId;
        }

        $payments = Cashier::stripe()->invoicePayments->all([
            'invoice' => $this->invoice->id,
            'status' => 'paid',
        ]);

        $this->paymentIntentId = collect($payments->data)
            ->map(fn (StripeObject $invoicePayment): ?string => $invoicePayment->payment->payment_intent ?? null)
            ->filter()
            ->first();

        if (! $this->paymentIntentId) {
            Log::warning('No payment intent found for paid invoice', ['invoice_id' => $this->invoice->id]);
        }

        return $this->paymentIntentId;
    }

    private function currentPeriodEnd(StripeSubscription $subscription): CarbonInterface
    {
        if (! $planItem = Subscription::planItem($subscription)) {
            throw new UnexpectedValueException('Failed to find the plan on the Stripe subscription.');
        }

        return Date::createFromTimestamp($planItem->current_period_end);
    }

    private function sendDeveloperSaleNotifications(string $invoiceId): void
    {
        $payouts = PluginPayout::query()
            ->whereHas('pluginLicense', fn ($query) => $query->where('stripe_invoice_id', $invoiceId))
            ->with(['pluginLicense.plugin', 'developerAccount.user'])
            ->get();

        if ($payouts->isEmpty()) {
            return;
        }

        $payouts->groupBy('developer_account_id')
            ->each(function ($developerPayouts) {
                $developerAccount = $developerPayouts->first()->developerAccount;

                if (! $developerAccount || ! $developerAccount->user) {
                    return;
                }

                $developerAccount->user->notify(new PluginSaleCompleted($developerPayouts));
            });
    }

    private function notifyUltraSubscriber(): void
    {
        $line = $this->findPlanLineItem();

        if (! $line || ! $priceId = $this->priceId($line)) {
            return;
        }

        try {
            $plan = Subscription::fromStripePriceId($priceId);
        } catch (RuntimeException) {
            return;
        }

        if ($plan !== Subscription::Max) {
            return;
        }

        $this->billable()->notify(new UltraSubscriptionStarted);
    }

    private function billable(): User
    {
        if ($user = Cashier::findBillable($this->invoice->customer)) {
            return $user;
        }

        $customer = Cashier::stripe()->customers->retrieve($this->invoice->customer);

        dispatch_sync(new CreateUserFromStripeCustomer($customer));

        return Cashier::findBillable($this->invoice->customer);
    }
}

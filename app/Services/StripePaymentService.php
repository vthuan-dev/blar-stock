<?php

namespace App\Services;

use App\Models\PackPurchase;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Log;

class StripePaymentService
{
    protected $stripe;

    public function __construct()
    {
        // Initialize Stripe with API key
        if (class_exists('\Stripe\Stripe')) {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
        }
    }

    /**
     * Create payment intent for purchase
     */
    public function createPaymentIntent(
        PackPurchase $purchase,
        ?string $paymentMethodId = null,
        bool $saveCard = false
    ): array {
        try {
            $params = [
                'amount' => (int)($purchase->getDiscountedTotal() * 100), // Convert to cents
                'currency' => 'usd',
                'description' => "Purchase: {$purchase->pack->name} ({$purchase->license_type} license)",
                'metadata' => [
                    'purchase_id' => $purchase->id,
                    'user_id' => $purchase->user_id,
                    'pack_id' => $purchase->pack_id,
                ],
            ];

            if ($paymentMethodId) {
                $params['payment_method'] = $paymentMethodId;
                $params['confirm'] = true;
                $params['return_url'] = route('user.pack.success', $purchase->id);
            }

            if ($saveCard) {
                $params['setup_future_usage'] = 'off_session';
                $params['customer'] = $this->getOrCreateCustomer($purchase->user_id);
            }

            $paymentIntent = \Stripe\PaymentIntent::create($params);

            return [
                'success' => true,
                'payment_intent' => $paymentIntent,
                'client_secret' => $paymentIntent->client_secret,
                'requires_action' => $paymentIntent->status === 'requires_action',
            ];
        } catch (\Exception $e) {
            Log::error('Stripe payment intent creation failed', [
                'error' => $e->getMessage(),
                'purchase_id' => $purchase->id,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Confirm payment intent
     */
    public function confirmPayment(string $paymentIntentId): array
    {
        try {
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

            return [
                'success' => $paymentIntent->status === 'succeeded',
                'payment_intent' => $paymentIntent,
                'status' => $paymentIntent->status,
            ];
        } catch (\Exception $e) {
            Log::error('Stripe payment confirmation failed', [
                'error' => $e->getMessage(),
                'payment_intent_id' => $paymentIntentId,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Save payment method for future use
     */
    public function savePaymentMethod(int $userId, string $paymentMethodId): ?PaymentMethod
    {
        try {
            $stripePaymentMethod = \Stripe\PaymentMethod::retrieve($paymentMethodId);

            // Attach to customer if not already attached
            if (!$stripePaymentMethod->customer) {
                $customerId = $this->getOrCreateCustomer($userId);
                $stripePaymentMethod->attach(['customer' => $customerId]);
            }

            $paymentMethod = PaymentMethod::create([
                'user_id' => $userId,
                'gateway' => 'stripe',
                'type' => 'card',
                'token' => $paymentMethodId,
                'last4' => $stripePaymentMethod->card->last4,
                'brand' => $stripePaymentMethod->card->brand,
                'expiry_month' => $stripePaymentMethod->card->exp_month,
                'expiry_year' => $stripePaymentMethod->card->exp_year,
                'is_active' => true,
            ]);

            // Set as default if it's the first payment method
            $existingCount = PaymentMethod::where('user_id', $userId)
                ->where('id', '!=', $paymentMethod->id)
                ->count();

            if ($existingCount === 0) {
                $paymentMethod->setAsDefault();
            }

            return $paymentMethod;
        } catch (\Exception $e) {
            Log::error('Failed to save payment method', [
                'error' => $e->getMessage(),
                'user_id' => $userId,
                'payment_method_id' => $paymentMethodId,
            ]);

            return null;
        }
    }

    /**
     * Get saved payment methods for user
     */
    public function getSavedPaymentMethods(int $userId): array
    {
        try {
            return PaymentMethod::where('user_id', $userId)
                ->where('gateway', 'stripe')
                ->active()
                ->orderBy('is_default', 'desc')
                ->orderBy('created_at', 'desc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::warning('Could not retrieve saved payment methods (table may not exist): ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get or create Stripe customer for user
     */
    protected function getOrCreateCustomer(int $userId): string
    {
        $user = \App\Models\User::find($userId);

        // Check if user already has a Stripe customer ID
        if ($user->stripe_customer_id) {
            return $user->stripe_customer_id;
        }

        // Create new Stripe customer
        try {
            $customer = \Stripe\Customer::create([
                'email' => $user->email,
                'name' => $user->fullname ?? $user->username,
                'metadata' => [
                    'user_id' => $userId,
                ],
            ]);

            // Save customer ID to user
            $user->stripe_customer_id = $customer->id;
            $user->save();

            return $customer->id;
        } catch (\Exception $e) {
            Log::error('Failed to create Stripe customer', [
                'error' => $e->getMessage(),
                'user_id' => $userId,
            ]);

            throw $e;
        }
    }

    /**
     * Handle webhook events
     */
    public function handleWebhook(array $payload): void
    {
        try {
            $event = $payload;

            switch ($event['type']) {
                case 'payment_intent.succeeded':
                    $this->handlePaymentIntentSucceeded($event['data']['object']);
                    break;

                case 'payment_intent.payment_failed':
                    $this->handlePaymentIntentFailed($event['data']['object']);
                    break;

                case 'charge.refunded':
                    $this->handleChargeRefunded($event['data']['object']);
                    break;

                default:
                    Log::info('Unhandled Stripe webhook event', ['type' => $event['type']]);
            }
        } catch (\Exception $e) {
            Log::error('Stripe webhook handling failed', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);
        }
    }

    /**
     * Handle successful payment intent
     */
    protected function handlePaymentIntentSucceeded(array $paymentIntent): void
    {
        $purchaseId = $paymentIntent['metadata']['purchase_id'] ?? null;

        if (!$purchaseId) {
            return;
        }

        $purchase = PackPurchase::find($purchaseId);

        if (!$purchase) {
            return;
        }

        // Update purchase status
        $purchase->gateway_transaction_id = $paymentIntent['id'];
        $purchase->gateway_response = json_encode($paymentIntent);
        $purchase->markAsCompleted();

        Log::info('Payment intent succeeded', [
            'purchase_id' => $purchaseId,
            'payment_intent_id' => $paymentIntent['id'],
        ]);
    }

    /**
     * Handle failed payment intent
     */
    protected function handlePaymentIntentFailed(array $paymentIntent): void
    {
        $purchaseId = $paymentIntent['metadata']['purchase_id'] ?? null;

        if (!$purchaseId) {
            return;
        }

        $purchase = PackPurchase::find($purchaseId);

        if (!$purchase) {
            return;
        }

        // Update purchase status
        $purchase->gateway_response = json_encode($paymentIntent);
        $purchase->markAsFailed();

        Log::warning('Payment intent failed', [
            'purchase_id' => $purchaseId,
            'payment_intent_id' => $paymentIntent['id'],
            'error' => $paymentIntent['last_payment_error']['message'] ?? 'Unknown error',
        ]);
    }

    /**
     * Handle charge refunded
     */
    protected function handleChargeRefunded(array $charge): void
    {
        // Find purchase by transaction ID
        $purchase = PackPurchase::where('gateway_transaction_id', $charge['payment_intent'])
            ->first();

        if (!$purchase) {
            return;
        }

        // TODO: Implement refund logic
        // - Deduct credits from user
        // - Update purchase status
        // - Send notification

        Log::info('Charge refunded', [
            'purchase_id' => $purchase->id,
            'charge_id' => $charge['id'],
        ]);
    }
}

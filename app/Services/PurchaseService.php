<?php

namespace App\Services;

use App\Models\ImagePack;
use App\Models\PackPurchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    protected $creditService;
    protected $stripeService;
    protected $paypalService;
    protected $discountService;

    public function __construct(
        CreditService $creditService,
        StripePaymentService $stripeService,
        PayPalPaymentService $paypalService,
        DiscountService $discountService
    ) {
        $this->creditService = $creditService;
        $this->stripeService = $stripeService;
        $this->paypalService = $paypalService;
        $this->discountService = $discountService;
    }

    /**
     * Calculate total price for pack purchase
     */
    public function calculateTotal(
        int $packId,
        string $licenseType = 'standard',
        ?string $discountCode = null,
        ?int $userId = null
    ): array {
        $pack = ImagePack::findOrFail($packId);
        
        $basePrice = $pack->price;
        $licenseUpgradePrice = 0;
        
        if ($licenseType === 'enhanced' && $pack->supportsEnhancedLicense()) {
            $licenseUpgradePrice = $pack->getEnhancedUpgradePrice();
        }
        
        $totalPrice = $basePrice + $licenseUpgradePrice;
        $discountAmount = 0;
        $discountCodeId = null;

        // Apply discount if provided
        if ($discountCode && $userId) {
            $validation = $this->discountService->validateCode($discountCode, $userId, $totalPrice);
            
            if ($validation['valid']) {
                $discountAmount = $validation['discount_amount'];
                $discountCodeId = $validation['discount_code_id'];
            }
        }

        $finalTotal = max(0, $totalPrice - $discountAmount);
        
        return [
            'pack' => $pack,
            'base_price' => $basePrice,
            'license_upgrade_price' => $licenseUpgradePrice,
            'total_price' => $totalPrice,
            'discount_amount' => $discountAmount,
            'discount_code_id' => $discountCodeId,
            'final_total' => $finalTotal,
            'credits_to_grant' => $pack->quantity,
        ];
    }

    /**
     * Calculate total for video pack purchase
     */
    public function calculateVideoTotal(
        int $packId,
        string $licenseType = 'standard',
        ?string $discountCode = null,
        ?int $userId = null
    ): array {
        $pack = \App\Models\VideoPack::findOrFail($packId);
        
        $basePrice = $pack->price;
        $licenseUpgradePrice = 0;
        
        // For video assets, enhanced license pricing is handled differently
        // Enhanced license fee is already included in the resolution price
        // when user selects "Upgrade to Enhanced License" checkbox
        // The frontend should pass the total price including enhanced fee
        
        $totalPrice = $basePrice + $licenseUpgradePrice;
        $discountAmount = 0;
        $discountCodeId = null;

        // Apply discount if provided
        if ($discountCode && $userId) {
            $validation = $this->discountService->validateCode($discountCode, $userId, $totalPrice);
            
            if ($validation['valid']) {
                $discountAmount = $validation['discount_amount'];
                $discountCodeId = $validation['discount_code_id'];
            }
        }

        $finalTotal = max(0, $totalPrice - $discountAmount);
        
        return [
            'pack' => $pack,
            'base_price' => $basePrice,
            'license_upgrade_price' => $licenseUpgradePrice,
            'total_price' => $totalPrice,
            'discount_amount' => $discountAmount,
            'discount_code_id' => $discountCodeId,
            'final_total' => $finalTotal,
            'credits_to_grant' => $pack->quantity,
        ];
    }

    /**
     * Calculate video total with frontend-provided price (NEW PRICING LOGIC)
     */
    public function calculateVideoTotalWithPrice(
        int $packId,
        int $resolutionId,
        string $licenseType = 'standard',
        float $frontendPrice,
        ?string $discountCode = null,
        ?int $userId = null
    ): array {
        $pack = \App\Models\VideoPack::findOrFail($packId);
        $resolution = \App\Models\VideoResolution::findOrFail($resolutionId);
        
        // Use frontend calculated price (already includes enhanced license if selected)
        $totalPrice = $frontendPrice;
        $basePrice = $frontendPrice; // For display purposes
        $licenseUpgradePrice = 0; // Already included in frontend price
        
        $discountAmount = 0;
        $discountCodeId = null;

        // Apply discount if provided
        if ($discountCode && $userId) {
            $validation = $this->discountService->validateCode($discountCode, $userId, $totalPrice);
            
            if ($validation['valid']) {
                $discountAmount = $validation['discount_amount'];
                $discountCodeId = $validation['discount_code_id'];
            }
        }

        $finalTotal = max(0, $totalPrice - $discountAmount);
        
        // Add resolution info to pack for display
        $pack->selected_resolution = $resolution;
        $pack->display_name = $pack->name . " (" . $resolution->name . ")";
        
        return [
            'pack' => $pack,
            'base_price' => $basePrice,
            'license_upgrade_price' => $licenseUpgradePrice,
            'total_price' => $totalPrice,
            'discount_amount' => $discountAmount,
            'discount_code_id' => $discountCodeId,
            'final_total' => $finalTotal,
            'credits_to_grant' => $pack->quantity,
            'resolution_name' => $resolution->name, // Add resolution name for display
            'license_type' => $licenseType, // Add license type for display
        ];
    }

    /**
     * Calculate total for video resolution purchase (on-demand)
     */
    public function calculateVideoResolutionTotal(
        int $resolutionId,
        string $licenseType = 'standard',
        ?string $discountCode = null,
        ?int $userId = null
    ): array {
        $resolution = \App\Models\VideoResolution::findOrFail($resolutionId);
        
        $basePrice = $resolution->base_price;
        $licenseUpgradePrice = 0;
        
        // Add enhanced license fee if selected
        if ($licenseType === 'enhanced') {
            $licenseUpgradePrice = $resolution->enhanced_license_price;
        }
        
        $totalPrice = $basePrice + $licenseUpgradePrice;
        $discountAmount = 0;
        $discountCodeId = null;

        // Apply discount if provided
        if ($discountCode && $userId) {
            $validation = $this->discountService->validateCode($discountCode, $userId, $totalPrice);
            
            if ($validation['valid']) {
                $discountAmount = $validation['discount_amount'];
                $discountCodeId = $validation['discount_code_id'];
            }
        }

        $finalTotal = max(0, $totalPrice - $discountAmount);
        
        return [
            'pack' => $resolution, // Use resolution as "pack" for consistency
            'base_price' => $basePrice,
            'license_upgrade_price' => $licenseUpgradePrice,
            'total_price' => $totalPrice,
            'discount_amount' => $discountAmount,
            'discount_code_id' => $discountCodeId,
            'final_total' => $finalTotal,
            'credits_to_grant' => 1, // On-demand gives 1 credit
        ];
    }

    /**
     * Create a new pack purchase
     */
    public function createPurchase(
        int $userId,
        int $packId,
        string $licenseType = 'standard',
        string $paymentMethod = 'balance',
        ?string $discountCode = null,
        ?array $billingInfo = null
    ): ?PackPurchase {
        try {
            $calculation = $this->calculateTotal($packId, $licenseType, $discountCode, $userId);
            $pack = $calculation['pack'];

            $purchaseData = [
                'user_id' => $userId,
                'pack_id' => $packId,
                'license_type' => $licenseType,
                'quantity' => $pack->quantity,
                'base_price' => $calculation['base_price'],
                'license_upgrade_price' => $calculation['license_upgrade_price'],
                'total_price' => $calculation['total_price'],
                'discount_amount' => $calculation['discount_amount'],
                'discount_code_id' => $calculation['discount_code_id'],
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'credits_granted' => $calculation['credits_to_grant'],
            ];

            // Add billing info if provided
            if ($billingInfo) {
                $purchaseData = array_merge($purchaseData, [
                    'billing_name' => $billingInfo['name'] ?? null,
                    'billing_address' => $billingInfo['address'] ?? null,
                    'billing_city' => $billingInfo['city'] ?? null,
                    'billing_state' => $billingInfo['state'] ?? null,
                    'billing_postal_code' => $billingInfo['postal_code'] ?? null,
                    'billing_country' => $billingInfo['country'] ?? null,
                ]);
            }

            $purchase = PackPurchase::create($purchaseData);

            // Apply discount if provided
            if ($calculation['discount_code_id']) {
                $this->discountService->applyDiscount(
                    $purchase->id,
                    $calculation['discount_code_id'],
                    $userId
                );
            }

            return $purchase;
        } catch (\Exception $e) {
            \Log::error('Failed to create purchase: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Process payment with user balance
     */
    public function processBalancePayment(PackPurchase $purchase): bool
    {
        try {
            DB::beginTransaction();

            $user = User::findOrFail($purchase->user_id);

            // Check if user has enough balance
            $finalAmount = $purchase->getDiscountedTotal();
            if ($user->balance < $finalAmount) {
                DB::rollBack();
                return false;
            }

            // Deduct from user balance
            $user->balance -= $finalAmount;
            $user->save();

            // Mark purchase as completed
            $purchase->markAsCompleted();

            // Grant credits to user
            $this->grantCredits($purchase);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to process balance payment: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Process payment with Stripe
     */
    public function processStripePayment(
        PackPurchase $purchase,
        string $paymentMethodId,
        bool $saveCard = false
    ): array {
        try {
            $result = $this->stripeService->createPaymentIntent(
                $purchase,
                $paymentMethodId,
                $saveCard
            );

            if (!$result['success']) {
                return [
                    'success' => false,
                    'message' => $result['error'] ?? 'Payment failed',
                ];
            }

            // Save payment method if requested
            if ($saveCard && $result['payment_intent']->status === 'succeeded') {
                $this->stripeService->savePaymentMethod($purchase->user_id, $paymentMethodId);
            }

            // If payment succeeded immediately
            if ($result['payment_intent']->status === 'succeeded') {
                $purchase->gateway_transaction_id = $result['payment_intent']->id;
                $purchase->gateway_response = json_encode($result['payment_intent']);
                $purchase->markAsCompleted();
                $this->grantCredits($purchase);

                return [
                    'success' => true,
                    'requires_action' => false,
                    'redirect_url' => route('user.pack.success', $purchase->id),
                ];
            }

            // If payment requires 3D Secure
            if ($result['requires_action']) {
                return [
                    'success' => true,
                    'requires_action' => true,
                    'client_secret' => $result['client_secret'],
                    'redirect_url' => route('user.pack.success', $purchase->id),
                ];
            }

            return [
                'success' => false,
                'message' => 'Payment processing failed',
            ];
        } catch (\Exception $e) {
            \Log::error('Stripe payment processing failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Process payment with PayPal
     */
    public function processPayPalPayment(PackPurchase $purchase): array
    {
        try {
            $result = $this->paypalService->createOrder($purchase);

            if (!$result['success']) {
                return [
                    'success' => false,
                    'message' => $result['error'] ?? 'Failed to create PayPal order',
                ];
            }

            return [
                'success' => true,
                'order_id' => $result['order_id'],
                'order' => $result['order'],
            ];
        } catch (\Exception $e) {
            \Log::error('PayPal payment processing failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Complete PayPal payment
     */
    public function completePayPalPayment(PackPurchase $purchase, string $orderId): bool
    {
        try {
            \Log::info('Starting PayPal payment completion', [
                'purchase_id' => $purchase->id,
                'order_id' => $orderId,
            ]);

            DB::beginTransaction();

            $result = $this->paypalService->captureOrder($orderId);

            \Log::info('PayPal capture result', $result);

            if (!$result['success']) {
                \Log::error('PayPal capture failed', $result);
                DB::rollBack();
                return false;
            }

            // Update purchase
            $purchase->gateway_transaction_id = $result['transaction_id'];
            $purchase->gateway_response = json_encode($result['capture']);
            $purchase->markAsCompleted();

            \Log::info('Purchase marked as completed', [
                'purchase_id' => $purchase->id,
                'status' => $purchase->payment_status,
            ]);

            // Grant credits
            $creditsGranted = $this->grantCredits($purchase);

            \Log::info('Credits granted', [
                'purchase_id' => $purchase->id,
                'success' => $creditsGranted,
            ]);

            DB::commit();
            
            \Log::info('PayPal payment completed successfully', [
                'purchase_id' => $purchase->id,
            ]);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to complete PayPal payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    /**
     * Grant credits to user after successful purchase
     */
    public function grantCredits(PackPurchase $purchase): bool
    {
        if (!$purchase->isCompleted()) {
            return false;
        }

        // Load pack relationship if not already loaded to avoid null exception
        if (!$purchase->relationLoaded('pack')) {
            $purchase->load('pack');
        }

        $packName = $purchase->pack->name ?? 'Pack #' . $purchase->pack_id;
        $description = "Purchased {$packName} ({$purchase->license_type} license)";

        return $this->creditService->addCredits(
            $purchase->user_id,
            $purchase->credits_granted,
            'purchase',
            $purchase->id,
            $description
        );
    }

    /**
     * Get purchase history for user
     */
    public function getPurchaseHistory(int $userId, int $perPage = 15)
    {
        return PackPurchase::where('user_id', $userId)
            ->with('pack')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Create a new video pack purchase
     */
    public function createVideoPurchase(
        int $userId,
        ?int $packId,
        ?int $resolutionId,
        string $licenseType = 'standard',
        string $paymentMethod = 'balance',
        ?string $discountCode = null,
        ?array $billingInfo = null,
        string $purchaseType = 'subscription'
    ): ?PackPurchase {
        try {
            if ($purchaseType === 'on_demand' && $resolutionId) {
                // Video on-demand purchase
                $calculation = $this->calculateVideoResolutionTotal($resolutionId, $licenseType, $discountCode, $userId);
                $pack = $calculation['pack']; // This is actually a resolution
                $quantity = 1;
            } else {
                // Video subscription purchase
                $calculation = $this->calculateVideoTotal($packId, $licenseType, $discountCode, $userId);
                $pack = $calculation['pack'];
                $quantity = $pack->quantity;
            }

            $purchaseData = [
                'user_id' => $userId,
                'pack_id' => $packId,
                'license_type' => $licenseType,
                'quantity' => $quantity,
                'base_price' => $calculation['base_price'],
                'license_upgrade_price' => $calculation['license_upgrade_price'],
                'total_price' => $calculation['total_price'],
                'discount_amount' => $calculation['discount_amount'],
                'discount_code_id' => $calculation['discount_code_id'],
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'credits_granted' => $calculation['credits_to_grant'],
            ];

            // Add video-specific data
            if ($resolutionId) {
                $purchaseData['video_resolution_id'] = $resolutionId;
            }

            // Add billing info if provided
            if ($billingInfo) {
                $purchaseData = array_merge($purchaseData, [
                    'billing_name' => $billingInfo['name'] ?? null,
                    'billing_address' => $billingInfo['address'] ?? null,
                    'billing_city' => $billingInfo['city'] ?? null,
                    'billing_state' => $billingInfo['state'] ?? null,
                    'billing_postal_code' => $billingInfo['postal_code'] ?? null,
                    'billing_country' => $billingInfo['country'] ?? null,
                ]);
            }

            $purchase = PackPurchase::create($purchaseData);

            // Apply discount if provided
            if ($calculation['discount_code_id']) {
                $this->discountService->applyDiscount(
                    $purchase->id,
                    $calculation['discount_code_id'],
                    $userId
                );
            }

            return $purchase;
        } catch (\Exception $e) {
            \Log::error('Failed to create video purchase: ' . $e->getMessage());
            return null;
        }
    }
}
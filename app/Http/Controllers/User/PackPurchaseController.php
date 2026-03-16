<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ImagePack;
use App\Models\PackPurchase;
use App\Services\CreditService;
use App\Services\PurchaseService;
use App\Services\StripePaymentService;
use App\Services\PayPalPaymentService;
use App\Services\DiscountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PackPurchaseController extends Controller
{
    protected $purchaseService;
    protected $creditService;
    protected $stripeService;
    protected $paypalService;
    protected $discountService;

    public function __construct(
        PurchaseService $purchaseService,
        CreditService $creditService,
        StripePaymentService $stripeService,
        PayPalPaymentService $paypalService,
        DiscountService $discountService
    ) {
        parent::__construct(); // Call parent constructor to set activeTheme
        $this->purchaseService = $purchaseService;
        $this->creditService = $creditService;
        $this->stripeService = $stripeService;
        $this->paypalService = $paypalService;
        $this->discountService = $discountService;
    }

    /**
     * Check if user has sufficient balance for pack purchase (AJAX)
     */
    public function checkBalance(Request $request)
    {
        $this->validate($request, [
            'pack_id' => 'required|exists:image_packs,id',
            'license_type' => 'required|in:standard,enhanced',
        ]);

        $user = auth()->user();
        $packId = $request->pack_id;
        $licenseType = $request->license_type;

        // Calculate total
        $calculation = $this->purchaseService->calculateTotal($packId, $licenseType);
        $totalPrice = $calculation['total_price'];

        // Check if user has sufficient balance
        $hasSufficientBalance = $user->hasSufficientBalance($totalPrice);

        return response()->json([
            'has_balance' => $hasSufficientBalance,
            'user_balance' => $user->balance,
            'required_amount' => $totalPrice,
            'pack_name' => $calculation['pack']->name,
        ]);
    }

    /**
     * Show checkout page
     */
    public function checkout(Request $request)
    {
        // Determine if this is a video asset checkout
        $assetType = $request->asset_type ?? 'image';
        $purchaseType = $request->purchase_type ?? 'pack';
        
        // Check if this is actually a video asset by checking type = 2
        if ($request->asset_id) {
            $asset = \App\Models\Image::find($request->asset_id);
            if ($asset && $asset->type == 2) {
                $assetType = 'video';
            }
        }
        
        if ($assetType === 'video' && $purchaseType === 'on_demand') {
            // Video on-demand: validate resolution_id
            $this->validate($request, [
                'resolution_id' => 'required|integer|min:1', // Changed from exists:video_resolutions,id
                'license_type' => 'required|in:standard,enhanced',
                'asset_id' => 'nullable|exists:images,id',
            ]);
        } elseif ($assetType === 'video' && ($purchaseType === 'pack' || $purchaseType === 'subscription')) {
            // Video subscription: validate pack_id in video_packs table
            $this->validate($request, [
                'pack_id' => 'required|exists:video_packs,id',
                'resolution_id' => 'required|integer|min:1', // Changed from exists:video_resolutions,id
                'license_type' => 'required|in:standard,enhanced',
                'asset_id' => 'nullable|exists:images,id',
                'total_price' => 'nullable|numeric|min:0', // Accept total price from frontend
            ]);
        } else {
            // Image assets: validate pack_id in image_packs table
            $this->validate($request, [
                'pack_id' => 'required|exists:image_packs,id',
                'license_type' => 'required|in:standard,enhanced',
                'asset_id' => 'nullable|exists:images,id',
            ]);
        }

        $user = auth()->user();
        $packId = $request->pack_id;
        $resolutionId = $request->resolution_id;
        $licenseType = $request->license_type;
        $assetId = $request->asset_id;

        // Save asset_id in session for post-purchase redirect
        if ($assetId) {
            session(['purchase_asset_id' => $assetId]);
        }

        // Calculate total based on asset type and purchase type
        if ($assetType === 'video' && $purchaseType === 'on_demand') {
            $calculation = $this->purchaseService->calculateVideoResolutionTotal($resolutionId, $licenseType);
        } elseif ($assetType === 'video') {
            // For video subscription, use frontend calculated price if provided
            if ($request->has('total_price') && $request->total_price > 0) {
                $calculation = $this->purchaseService->calculateVideoTotalWithPrice($packId, $resolutionId, $licenseType, $request->total_price);
            } else {
                $calculation = $this->purchaseService->calculateVideoTotal($packId, $licenseType);
            }
        } else {
            $calculation = $this->purchaseService->calculateTotal($packId, $licenseType);
        }
        $pack = $calculation['pack'];

        // Check if enhanced license is valid for this pack
        // For video assets, enhanced license is handled at resolution level, not pack level
        if ($licenseType === 'enhanced' && $assetType !== 'video' && !$pack->supportsEnhancedLicense()) {
            $toast[] = ['error', 'Enhanced license is not available for this pack'];
            return back()->withToasts($toast);
        }

        // Get saved payment methods
        $savedPaymentMethods = $this->stripeService->getSavedPaymentMethods($user->id);

        // Get Stripe publishable key
        $stripeKey = config('services.stripe.key');

        $pageTitle = 'Checkout';
        $setting = bs(); // Get site settings
        
        // Return full page (iframe will load this)
        return view($this->activeTheme . 'user.pack.checkout', compact(
            'pageTitle',
            'user',
            'pack',
            'licenseType',
            'calculation',
            'savedPaymentMethods',
            'stripeKey',
            'setting',
            'assetType',
            'purchaseType'
        ));
    }

    /**
     * Process purchase
     */
    public function purchase(Request $request)
    {
        try {
            // Determine asset type first
            $assetType = $request->asset_type ?? 'image';
            $purchaseType = $request->purchase_type ?? 'pack';
            $assetId = $request->asset_id;

            // Check if this is actually a video asset by checking type = 2
            if ($assetId) {
                $asset = \App\Models\Image::find($assetId);
                if ($asset && $asset->type == 2) {
                    $assetType = 'video';
                }
            }

            // Validate based on asset type and purchase type
            if ($assetType === 'video' && $purchaseType === 'on_demand') {
                $this->validate($request, [
                    'resolution_id' => 'required|integer|min:1', // Changed from exists:video_resolutions,id
                    'license_type' => 'required|in:standard,enhanced',
                    'payment_method' => 'required|in:balance,card,paypal',
                    'asset_id' => 'nullable|exists:images,id',
                    'discount_code' => 'nullable|string',
                    'billing_name' => 'required_if:payment_method,card,paypal',
                    'billing_address' => 'nullable|string',
                    'billing_city' => 'nullable|string',
                    'billing_postal_code' => 'nullable|string',
                    'billing_country' => 'nullable|string',
                    'payment_method_id' => 'required_if:payment_method,card',
                    'save_card' => 'nullable|boolean',
                ]);
            } elseif ($assetType === 'video' && ($purchaseType === 'pack' || $purchaseType === 'subscription')) {
                $this->validate($request, [
                    'pack_id' => 'required|exists:video_packs,id',
                    'license_type' => 'required|in:standard,enhanced',
                    'payment_method' => 'required|in:balance,card,paypal',
                    'asset_id' => 'nullable|exists:images,id',
                    'discount_code' => 'nullable|string',
                    'billing_name' => 'required_if:payment_method,card,paypal',
                    'billing_address' => 'nullable|string',
                    'billing_city' => 'nullable|string',
                    'billing_postal_code' => 'nullable|string',
                    'billing_country' => 'nullable|string',
                    'payment_method_id' => 'required_if:payment_method,card',
                    'save_card' => 'nullable|boolean',
                ]);
            } else {
                $this->validate($request, [
                    'pack_id' => 'required|exists:image_packs,id',
                    'license_type' => 'required|in:standard,enhanced',
                    'payment_method' => 'required|in:balance,card,paypal',
                    'asset_id' => 'nullable|exists:images,id',
                    'discount_code' => 'nullable|string',
                    'billing_name' => 'required_if:payment_method,card,paypal',
                    'billing_address' => 'nullable|string',
                    'billing_city' => 'nullable|string',
                    'billing_postal_code' => 'nullable|string',
                    'billing_country' => 'nullable|string',
                    'payment_method_id' => 'required_if:payment_method,card',
                    'save_card' => 'nullable|boolean',
                ]);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }

        // Determine if this is a video asset checkout
        $assetType = $request->asset_type ?? 'image';
        $purchaseType = $request->purchase_type ?? 'pack';
        $assetId = $request->asset_id;

        // Check if this is actually a video asset by checking type = 2
        if ($assetId) {
            $asset = \App\Models\Image::find($assetId);
            if ($asset && $asset->type == 2) {
                $assetType = 'video';
            }
        }

        // Save asset_id in session for post-purchase redirect
        if ($assetId) {
            session(['purchase_asset_id' => $assetId]);
        }

        // Prepare billing info
        $billingInfo = null;
        if (in_array($paymentMethod, ['card', 'paypal'])) {
            $billingInfo = [
                'name' => $request->billing_name,
                'address' => $request->billing_address,
                'city' => $request->billing_city,
                'state' => $request->billing_state,
                'postal_code' => $request->billing_postal_code,
                'country' => $request->billing_country,
            ];
        }

        // Create purchase record
        $purchase = $this->purchaseService->createPurchase(
            $user->id,
            $packId,
            $licenseType,
            $paymentMethod,
            $discountCode,
            $billingInfo
        );

        if (!$purchase) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create purchase',
                ], 500);
            }
            $toast[] = ['error', 'Failed to create purchase'];
            return back()->withToasts($toast);
        }

        // Process payment based on method
        if ($paymentMethod === 'balance') {
            return $this->processBalancePayment($purchase, $request);
        } elseif ($paymentMethod === 'card') {
            return $this->processCardPayment($purchase, $request);
        } elseif ($paymentMethod === 'paypal') {
            return $this->processPayPalPayment($purchase, $request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment method',
            ], 400);
        }
        $toast[] = ['error', 'Invalid payment method'];
        return back()->withToasts($toast);
    }

    /**
     * Process balance payment
     */
    protected function processBalancePayment(PackPurchase $purchase, Request $request)
    {
        $success = $this->purchaseService->processBalancePayment($purchase);
        
        if (!$success) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient balance',
                ], 400);
            }
            $toast[] = ['error', 'Insufficient balance'];
            return back()->withToasts($toast);
        }

        if ($request->expectsJson()) {
            // Return purchase data for modal display
            return response()->json([
                'success' => true,
                'purchase' => [
                    'id' => $purchase->id,
                    'pack_name' => $purchase->pack->name,
                    'license_type' => $purchase->license_type,
                    'total_price' => $purchase->total_price,
                    'credits_granted' => $purchase->credits_granted,
                ],
                'redirect_url' => route('user.pack.success', $purchase->id),
            ]);
        }

        $toast[] = ['success', 'Purchase completed successfully! Credits have been added to your account.'];
        return redirect()->route('user.pack.success', $purchase->id)->withToasts($toast);
    }

    /**
     * Process card payment with Stripe
     */
    protected function processCardPayment(PackPurchase $purchase, Request $request)
    {
        $result = $this->purchaseService->processStripePayment(
            $purchase,
            $request->payment_method_id,
            $request->save_card ?? false
        );

        if (!$result['success']) {
            // Always return JSON for card payments (called via AJAX)
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Payment failed',
            ], 400);
        }

        // If requires 3D Secure
        if ($result['requires_action']) {
            return response()->json([
                'success' => true,
                'requires_action' => true,
                'client_secret' => $result['client_secret'],
                'redirect_url' => $result['redirect_url'],
            ]);
        }

        // Payment succeeded
        return response()->json([
            'success' => true,
            'requires_action' => false,
            'redirect_url' => $result['redirect_url'],
        ]);
    }

    /**
     * Process PayPal payment
     */
    protected function processPayPalPayment(PackPurchase $purchase, Request $request)
    {
        $result = $this->purchaseService->processPayPalPayment($purchase);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Failed to create PayPal order',
            ]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $result['order_id'],
        ]);
    }

    /**
     * Show purchase success page
     */
    public function success($purchaseId)
    {
        $user = auth()->user();
        $purchase = PackPurchase::with('pack')->findOrFail($purchaseId);

        // Verify purchase belongs to user
        if ($purchase->user_id != $user->id) {
            abort(403);
        }

        $pageTitle = 'Purchase Successful';
        $userCredits = $this->creditService->getUserCredits($user->id);

        // Get asset_id from session if available
        $assetId = session('purchase_asset_id');
        $asset = null;
        
        if ($assetId) {
            $asset = \App\Models\Image::with(['imageFiles' => function($query) {
                $query->active()->orderBy('resolution');
            }])->find($assetId);
            // Clear the session after retrieving
            session()->forget('purchase_asset_id');
        }

        $setting = bs(); // Get site settings

        return view($this->activeTheme . 'user.pack.success', compact(
            'pageTitle',
            'user',
            'purchase',
            'userCredits',
            'asset',
            'setting'
        ));
    }

    /**
     * Show purchase history
     */
    public function history()
    {
        $user = auth()->user();
        $pageTitle = 'Purchase History';
        
        $purchases = $this->purchaseService->getPurchaseHistory($user->id);
        $userCredits = $this->creditService->getUserCredits($user->id);

        return view($this->activeTheme . 'user.pack.history', compact(
            'pageTitle',
            'user',
            'purchases',
            'userCredits'
        ));
    }

    /**
     * Validate discount code (AJAX)
     */
    public function validateDiscount(Request $request)
    {
        $this->validate($request, [
            'code' => 'required|string',
            'pack_id' => 'required|exists:image_packs,id',
            'license_type' => 'required|in:standard,enhanced',
        ]);

        $user = auth()->user();
        $code = $request->code;
        $packId = $request->pack_id;
        $licenseType = $request->license_type;

        // Calculate total without discount
        $calculation = $this->purchaseService->calculateTotal($packId, $licenseType);
        $totalPrice = $calculation['total_price'];

        // Validate discount code
        $validation = $this->discountService->validateCode($code, $user->id, $totalPrice);

        if (!$validation['valid']) {
            return response()->json([
                'valid' => false,
                'message' => $validation['message'],
            ]);
        }

        return response()->json([
            'valid' => true,
            'discount_amount' => $validation['discount_amount'],
            'final_total' => $validation['final_total'],
        ]);
    }

    /**
     * Create PayPal order (AJAX)
     */
    public function paypalCreateOrder(Request $request)
    {
        try {
            \Log::info('PayPal Create Order Request', $request->all());
            
            $this->validate($request, [
                'pack_id' => 'required|exists:image_packs,id',
                'license_type' => 'required|in:standard,enhanced',
                'discount_code' => 'nullable|string',
            ]);

            $user = auth()->user();
            
            \Log::info('User authenticated', ['user_id' => $user->id]);

            // Create purchase record
            $purchase = $this->purchaseService->createPurchase(
                $user->id,
                $request->pack_id,
                $request->license_type,
                'paypal',
                $request->discount_code
            );

            if (!$purchase) {
                \Log::error('Failed to create purchase');
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create purchase',
                ], 400);
            }
            
            \Log::info('Purchase created', ['purchase_id' => $purchase->id]);

            // Create PayPal order
            $result = $this->purchaseService->processPayPalPayment($purchase);
            
            \Log::info('PayPal order result', $result);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to create PayPal order',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'order_id' => $result['order_id'],
                'purchase_id' => $purchase->id,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('PayPal Create Order Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Capture PayPal order (AJAX)
     */
    public function paypalCaptureOrder(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required|string',
            'purchase_id' => 'required|exists:pack_purchases,id',
        ]);

        $user = auth()->user();
        $purchase = PackPurchase::findOrFail($request->purchase_id);

        // Verify purchase belongs to user
        if ($purchase->user_id != $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        // Capture PayPal order
        $success = $this->purchaseService->completePayPalPayment($purchase, $request->order_id);

        if (!$success) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to capture PayPal payment',
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('user.pack.success', $purchase->id),
        ]);
    }

    /**
     * Handle Stripe webhook
     */
    public function stripeWebhook(Request $request)
    {
        $payload = $request->all();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            // Verify webhook signature
            $event = \Stripe\Webhook::constructEvent(
                $request->getContent(),
                $sigHeader,
                $webhookSecret
            );

            // Handle webhook
            $this->stripeService->handleWebhook($event);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Stripe webhook failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Handle PayPal webhook
     */
    public function paypalWebhook(Request $request)
    {
        $payload = $request->all();

        try {
            // TODO: Verify PayPal webhook signature
            
            // Handle webhook
            $this->paypalService->handleWebhook($payload);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('PayPal webhook failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * PayPal return URL
     */
    public function paypalReturn(Request $request, $purchaseId)
    {
        $user = auth()->user();
        $purchase = PackPurchase::findOrFail($purchaseId);

        // Verify purchase belongs to user
        if ($purchase->user_id != $user->id) {
            abort(403);
        }

        // If payment is already completed, redirect to success
        if ($purchase->isCompleted()) {
            return redirect()->route('user.pack.success', $purchase->id);
        }

        // Otherwise, show processing page
        $pageTitle = 'Processing Payment';
        return view($this->activeTheme . 'user.pack.processing', compact(
            'pageTitle',
            'purchase'
        ));
    }
}

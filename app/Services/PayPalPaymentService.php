<?php

namespace App\Services;

use App\Models\PackPurchase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class PayPalPaymentService
{
    protected $baseUrl;
    protected $clientId;
    protected $clientSecret;

    public function __construct()
    {
        $mode = config('services.paypal.mode', 'sandbox');
        $this->baseUrl = $mode === 'live' 
            ? 'https://api-m.paypal.com' 
            : 'https://api-m.sandbox.paypal.com';
        
        $this->clientId = config('services.paypal.client_id');
        $this->clientSecret = config('services.paypal.client_secret');
    }

    /**
     * Get PayPal access token
     */
    protected function getAccessToken(): ?string
    {
        try {
            $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
                ->asForm()
                ->post("{$this->baseUrl}/v1/oauth2/token", [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            Log::error('Failed to get PayPal access token', [
                'response' => $response->json(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal access token request failed', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Create PayPal order
     */
    public function createOrder(PackPurchase $purchase): array
    {
        try {
            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                return [
                    'success' => false,
                    'error' => 'Failed to authenticate with PayPal',
                ];
            }

            $response = Http::withToken($accessToken)
                ->post("{$this->baseUrl}/v2/checkout/orders", [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'reference_id' => $purchase->id,
                            'description' => "{$purchase->pack->name} ({$purchase->license_type} license)",
                            'amount' => [
                                'currency_code' => 'USD',
                                'value' => number_format($purchase->getDiscountedTotal(), 2, '.', ''),
                            ],
                        ],
                    ],
                    'application_context' => [
                        'brand_name' => config('app.name'),
                        'return_url' => route('user.pack.paypal.return', $purchase->id),
                        'cancel_url' => route('user.pack.checkout', [
                            'pack_id' => $purchase->pack_id,
                            'license_type' => $purchase->license_type,
                        ]),
                    ],
                ]);

            if ($response->successful()) {
                $order = $response->json();

                return [
                    'success' => true,
                    'order_id' => $order['id'],
                    'order' => $order,
                ];
            }

            Log::error('PayPal order creation failed', [
                'response' => $response->json(),
                'purchase_id' => $purchase->id,
            ]);

            return [
                'success' => false,
                'error' => 'Failed to create PayPal order',
            ];
        } catch (\Exception $e) {
            Log::error('PayPal order creation exception', [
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
     * Capture PayPal order
     */
    public function captureOrder(string $orderId): array
    {
        try {
            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                return [
                    'success' => false,
                    'error' => 'Failed to authenticate with PayPal',
                ];
            }

            $response = Http::withToken($accessToken)
                ->withBody('{}', 'application/json')
                ->post("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");

            if ($response->successful()) {
                $capture = $response->json();

                // Check if capture was successful
                if ($capture['status'] === 'COMPLETED') {
                    return [
                        'success' => true,
                        'capture' => $capture,
                        'transaction_id' => $capture['purchase_units'][0]['payments']['captures'][0]['id'] ?? null,
                    ];
                }

                return [
                    'success' => false,
                    'error' => 'Payment was not completed',
                    'status' => $capture['status'],
                ];
            }

            Log::error('PayPal order capture failed', [
                'response' => $response->json(),
                'order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'error' => 'Failed to capture PayPal order',
            ];
        } catch (\Exception $e) {
            Log::error('PayPal order capture exception', [
                'error' => $e->getMessage(),
                'order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get order details
     */
    public function getOrderDetails(string $orderId): ?array
    {
        try {
            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                return null;
            }

            $response = Http::withToken($accessToken)
                ->get("{$this->baseUrl}/v2/checkout/orders/{$orderId}");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Failed to get PayPal order details', [
                'error' => $e->getMessage(),
                'order_id' => $orderId,
            ]);

            return null;
        }
    }

    /**
     * Handle webhook events
     */
    public function handleWebhook(array $payload): void
    {
        try {
            $eventType = $payload['event_type'] ?? null;

            switch ($eventType) {
                case 'CHECKOUT.ORDER.APPROVED':
                    $this->handleOrderApproved($payload['resource']);
                    break;

                case 'PAYMENT.CAPTURE.COMPLETED':
                    $this->handleCaptureCompleted($payload['resource']);
                    break;

                case 'PAYMENT.CAPTURE.DENIED':
                    $this->handleCaptureDenied($payload['resource']);
                    break;

                default:
                    Log::info('Unhandled PayPal webhook event', ['type' => $eventType]);
            }
        } catch (\Exception $e) {
            Log::error('PayPal webhook handling failed', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);
        }
    }

    /**
     * Handle order approved
     */
    protected function handleOrderApproved(array $order): void
    {
        $purchaseId = $order['purchase_units'][0]['reference_id'] ?? null;

        if (!$purchaseId) {
            return;
        }

        Log::info('PayPal order approved', [
            'purchase_id' => $purchaseId,
            'order_id' => $order['id'],
        ]);
    }

    /**
     * Handle capture completed
     */
    protected function handleCaptureCompleted(array $capture): void
    {
        // Extract purchase ID from custom_id or reference_id
        $purchaseId = $capture['custom_id'] ?? null;

        if (!$purchaseId) {
            return;
        }

        $purchase = PackPurchase::find($purchaseId);

        if (!$purchase) {
            return;
        }

        // Update purchase status
        $purchase->gateway_transaction_id = $capture['id'];
        $purchase->gateway_response = json_encode($capture);
        $purchase->markAsCompleted();

        Log::info('PayPal capture completed', [
            'purchase_id' => $purchaseId,
            'capture_id' => $capture['id'],
        ]);
    }

    /**
     * Handle capture denied
     */
    protected function handleCaptureDenied(array $capture): void
    {
        $purchaseId = $capture['custom_id'] ?? null;

        if (!$purchaseId) {
            return;
        }

        $purchase = PackPurchase::find($purchaseId);

        if (!$purchase) {
            return;
        }

        // Update purchase status
        $purchase->gateway_response = json_encode($capture);
        $purchase->markAsFailed();

        Log::warning('PayPal capture denied', [
            'purchase_id' => $purchaseId,
            'capture_id' => $capture['id'],
        ]);
    }
}

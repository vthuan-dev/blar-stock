<?php

namespace App\Services;

use App\Models\DiscountCode;
use App\Models\DiscountUsage;
use App\Models\PackPurchase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DiscountService
{
    /**
     * Validate discount code
     */
    public function validateCode(string $code, int $userId, float $purchaseAmount): array
    {
        try {
            $discount = DiscountCode::byCode($code)->first();

            if (!$discount) {
                return [
                    'valid' => false,
                    'message' => 'Invalid discount code',
                ];
            }

            if (!$discount->isValid()) {
                return [
                    'valid' => false,
                    'message' => 'This discount code is no longer valid',
                ];
            }

            if (!$discount->canBeUsedBy($userId)) {
                return [
                    'valid' => false,
                    'message' => 'You have already used this discount code',
                ];
            }

            if ($purchaseAmount < $discount->min_purchase) {
                return [
                    'valid' => false,
                    'message' => sprintf(
                        'Minimum purchase amount is $%.2f',
                        $discount->min_purchase
                    ),
                ];
            }

            $discountAmount = $discount->calculateDiscount($purchaseAmount);
            $finalTotal = max(0, $purchaseAmount - $discountAmount);

            return [
                'valid' => true,
                'discount_code_id' => $discount->id,
                'discount_amount' => $discountAmount,
                'final_total' => $finalTotal,
                'discount' => $discount,
            ];
        } catch (\Exception $e) {
            Log::error('Discount validation failed', [
                'error' => $e->getMessage(),
                'code' => $code,
                'user_id' => $userId,
            ]);

            return [
                'valid' => false,
                'message' => 'An error occurred while validating the discount code',
            ];
        }
    }

    /**
     * Apply discount to purchase
     */
    public function applyDiscount(int $purchaseId, int $discountCodeId, int $userId): bool
    {
        try {
            DB::beginTransaction();

            $purchase = PackPurchase::find($purchaseId);
            $discount = DiscountCode::find($discountCodeId);

            if (!$purchase || !$discount) {
                DB::rollBack();
                return false;
            }

            // Validate discount again
            $validation = $this->validateCode(
                $discount->code,
                $userId,
                $purchase->total_price
            );

            if (!$validation['valid']) {
                DB::rollBack();
                return false;
            }

            $discountAmount = $validation['discount_amount'];

            // Update purchase
            $purchase->discount_code_id = $discountCodeId;
            $purchase->discount_amount = $discountAmount;
            $purchase->save();

            // Create usage record
            DiscountUsage::create([
                'discount_code_id' => $discountCodeId,
                'user_id' => $userId,
                'purchase_id' => $purchaseId,
                'discount_amount' => $discountAmount,
                'created_at' => now(),
            ]);

            // Increment usage count
            $discount->incrementUsage();

            DB::commit();

            Log::info('Discount applied successfully', [
                'purchase_id' => $purchaseId,
                'discount_code_id' => $discountCodeId,
                'discount_amount' => $discountAmount,
            ]);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to apply discount', [
                'error' => $e->getMessage(),
                'purchase_id' => $purchaseId,
                'discount_code_id' => $discountCodeId,
            ]);

            return false;
        }
    }

    /**
     * Calculate discount amount
     */
    public function calculateDiscount(DiscountCode $discount, float $amount): float
    {
        return $discount->calculateDiscount($amount);
    }

    /**
     * Get user's discount usage history
     */
    public function getUserDiscountHistory(int $userId, int $limit = 50): array
    {
        return DiscountUsage::where('user_id', $userId)
            ->with(['discountCode', 'purchase'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get discount code statistics
     */
    public function getDiscountStatistics(int $discountCodeId): array
    {
        $discount = DiscountCode::with('usages')->find($discountCodeId);

        if (!$discount) {
            return [];
        }

        $totalDiscountGiven = DiscountUsage::where('discount_code_id', $discountCodeId)
            ->sum('discount_amount');

        $uniqueUsers = DiscountUsage::where('discount_code_id', $discountCodeId)
            ->distinct('user_id')
            ->count('user_id');

        return [
            'code' => $discount->code,
            'type' => $discount->type,
            'value' => $discount->value,
            'used_count' => $discount->used_count,
            'max_uses' => $discount->max_uses,
            'remaining_uses' => $discount->remaining_uses,
            'total_discount_given' => $totalDiscountGiven,
            'unique_users' => $uniqueUsers,
            'is_active' => $discount->is_active,
            'valid_from' => $discount->valid_from,
            'valid_until' => $discount->valid_until,
        ];
    }
}

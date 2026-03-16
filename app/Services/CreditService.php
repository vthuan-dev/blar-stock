<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserCredit;
use App\Models\CreditTransaction;
use Illuminate\Support\Facades\DB;

class CreditService
{
    /**
     * Get or create user credits record
     */
    public function getUserCredits(int $userId): UserCredit
    {
        return UserCredit::firstOrCreate(
            ['user_id' => $userId],
            [
                'total_credits' => 0,
                'used_credits' => 0,
                'available_credits' => 0,
            ]
        );
    }

    /**
     * Add credits to user account
     */
    public function addCredits(
        int $userId,
        int $amount,
        string $referenceType,
        int $referenceId,
        ?string $description = null
    ): bool {
        try {
            DB::beginTransaction();

            $userCredit = $this->getUserCredits($userId);
            $balanceBefore = $userCredit->available_credits;

            // Add credits
            $userCredit->addCredits($amount);
            $balanceAfter = $userCredit->available_credits;

            // Log transaction
            CreditTransaction::create([
                'user_id' => $userId,
                'type' => 'credit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description ?? "Added {$amount} credits from {$referenceType}",
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to add credits: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Deduct credits from user account
     */
    public function deductCredits(
        int $userId,
        int $amount,
        string $referenceType,
        int $referenceId,
        ?string $description = null
    ): bool {
        try {
            DB::beginTransaction();

            $userCredit = $this->getUserCredits($userId);
            $balanceBefore = $userCredit->available_credits;

            // Check if user has enough credits
            if (!$userCredit->hasEnoughCredits($amount)) {
                DB::rollBack();
                return false;
            }

            // Deduct credits
            $userCredit->deductCredits($amount);
            $balanceAfter = $userCredit->available_credits;

            // Log transaction
            CreditTransaction::create([
                'user_id' => $userId,
                'type' => 'debit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description ?? "Used {$amount} credits for {$referenceType}",
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to deduct credits: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get available credits for user
     */
    public function getAvailableCredits(int $userId): int
    {
        $userCredit = $this->getUserCredits($userId);
        return $userCredit->available_credits;
    }

    /**
     * Check if user has enough credits
     */
    public function hasEnoughCredits(int $userId, int $required): bool
    {
        return $this->getAvailableCredits($userId) >= $required;
    }

    /**
     * Get credit transactions for user
     */
    public function getTransactions(int $userId, int $limit = 50)
    {
        return CreditTransaction::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}

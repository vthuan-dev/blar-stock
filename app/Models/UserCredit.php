<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCredit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_credits',
        'used_credits',
        'available_credits',
    ];

    protected $casts = [
        'total_credits' => 'integer',
        'used_credits' => 'integer',
        'available_credits' => 'integer',
    ];

    /**
     * Get the user that owns the credits
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Add credits to user account
     */
    public function addCredits(int $amount): void
    {
        $this->total_credits += $amount;
        $this->available_credits += $amount;
        $this->save();
    }

    /**
     * Deduct credits from user account
     */
    public function deductCredits(int $amount): bool
    {
        if ($this->available_credits < $amount) {
            return false;
        }

        $this->used_credits += $amount;
        $this->available_credits -= $amount;
        $this->save();

        return true;
    }

    /**
     * Check if user has enough credits
     */
    public function hasEnoughCredits(int $required): bool
    {
        return $this->available_credits >= $required;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reference_type',
        'reference_id',
        'description',
    ];

    protected $casts = [
        'amount' => 'integer',
        'balance_before' => 'integer',
        'balance_after' => 'integer',
    ];

    /**
     * Get the user that owns the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reference model (purchase or download)
     */
    public function reference()
    {
        if ($this->reference_type === 'purchase') {
            return $this->belongsTo(PackPurchase::class, 'reference_id');
        } elseif ($this->reference_type === 'download') {
            return $this->belongsTo(Download::class, 'reference_id');
        }
        
        return null;
    }

    /**
     * Scope for credit transactions (adding credits)
     */
    public function scopeCredits($query)
    {
        return $query->where('type', 'credit');
    }

    /**
     * Scope for debit transactions (using credits)
     */
    public function scopeDebits($query)
    {
        return $query->where('type', 'debit');
    }

    /**
     * Scope for purchase transactions
     */
    public function scopePurchases($query)
    {
        return $query->where('reference_type', 'purchase');
    }

    /**
     * Scope for download transactions
     */
    public function scopeDownloads($query)
    {
        return $query->where('reference_type', 'download');
    }
}

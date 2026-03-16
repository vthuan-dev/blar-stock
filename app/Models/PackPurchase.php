<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pack_id',
        'license_type',
        'quantity',
        'base_price',
        'license_upgrade_price',
        'total_price',
        'payment_method',
        'payment_method_id',
        'discount_code_id',
        'discount_amount',
        'gateway_transaction_id',
        'gateway_response',
        'billing_name',
        'billing_address',
        'billing_city',
        'billing_state',
        'billing_postal_code',
        'billing_country',
        'payment_status',
        'transaction_id',
        'credits_granted',
        'purchased_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'base_price' => 'decimal:2',
        'license_upgrade_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'credits_granted' => 'integer',
        'purchased_at' => 'datetime',
    ];

    /**
     * Get the user that made the purchase
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the pack that was purchased
     */
    public function pack()
    {
        return $this->belongsTo(ImagePack::class, 'pack_id');
    }

    /**
     * Get downloads made with this purchase
     */
    public function downloads()
    {
        return $this->hasMany(Download::class, 'pack_purchase_id');
    }

    /**
     * Get the payment method used
     */
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the discount code used
     */
    public function discountCode()
    {
        return $this->belongsTo(DiscountCode::class);
    }

    /**
     * Get discount usage record
     */
    public function discountUsage()
    {
        return $this->hasOne(DiscountUsage::class, 'purchase_id');
    }

    /**
     * Check if purchase has discount
     */
    public function hasDiscount(): bool
    {
        return $this->discount_amount > 0;
    }

    /**
     * Get discounted total
     */
    public function getDiscountedTotal(): float
    {
        return $this->total_price - $this->discount_amount;
    }

    /**
     * Get final amount paid
     */
    public function getFinalAmountAttribute(): float
    {
        return $this->getDiscountedTotal();
    }

    /**
     * Check if purchase is completed
     */
    public function isCompleted(): bool
    {
        return $this->payment_status === 'completed';
    }

    /**
     * Check if purchase is pending
     */
    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    /**
     * Mark purchase as completed
     */
    public function markAsCompleted(): void
    {
        $this->payment_status = 'completed';
        $this->purchased_at = now();
        $this->save();
    }

    /**
     * Mark purchase as failed
     */
    public function markAsFailed(): void
    {
        $this->payment_status = 'failed';
        $this->save();
    }

    /**
     * Scope for completed purchases
     */
    public function scopeCompleted($query)
    {
        return $query->where('payment_status', 'completed');
    }

    /**
     * Scope for pending purchases
     */
    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }
}

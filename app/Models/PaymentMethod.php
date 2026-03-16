<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends Model
{
    protected $fillable = [
        'user_id',
        'gateway',
        'type',
        'token',
        'last4',
        'brand',
        'expiry_month',
        'expiry_year',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'expiry_month' => 'integer',
        'expiry_year' => 'integer',
    ];

    /**
     * Get the user that owns the payment method
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get display name for card
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->type === 'card') {
            return ucfirst($this->brand) . ' •••• ' . $this->last4;
        }
        
        return ucfirst($this->type);
    }

    /**
     * Get expiry display
     */
    public function getExpiryDisplayAttribute(): ?string
    {
        if ($this->expiry_month && $this->expiry_year) {
            return sprintf('%02d/%d', $this->expiry_month, $this->expiry_year);
        }
        
        return null;
    }

    /**
     * Check if card is expired
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_month || !$this->expiry_year) {
            return false;
        }

        $now = now();
        $expiry = \Carbon\Carbon::create($this->expiry_year, $this->expiry_month, 1)->endOfMonth();
        
        return $now->greaterThan($expiry);
    }

    /**
     * Set this payment method as default
     */
    public function setAsDefault(): bool
    {
        // Remove default from other methods
        static::where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);

        $this->is_default = true;
        return $this->save();
    }

    /**
     * Deactivate this payment method
     */
    public function deactivate(): bool
    {
        $this->is_active = false;
        $this->is_default = false;
        return $this->save();
    }

    /**
     * Scope: Active payment methods
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Default payment method
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope: By gateway
     */
    public function scopeByGateway($query, string $gateway)
    {
        return $query->where('gateway', $gateway);
    }
}

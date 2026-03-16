<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImagePack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'quantity',
        'price',
        'enhanced_license_price',
        'discount_percent',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'enhanced_license_price' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get purchases of this pack
     */
    public function purchases()
    {
        return $this->hasMany(PackPurchase::class, 'pack_id');
    }

    /**
     * Scope for active packs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Check if this pack supports enhanced license
     */
    public function supportsEnhancedLicense(): bool
    {
        return (float)$this->enhanced_license_price > 0;
    }

    /**
     * Calculate total price with optional enhanced license
     */
    public function calculateTotalPrice(bool $withEnhanced = false): float
    {
        $total = $this->price;
        
        if ($withEnhanced && $this->supportsEnhancedLicense()) {
            $total += $this->getEnhancedUpgradePrice();
        }
        
        return $total;
    }

    /**
     * Get enhanced license upgrade price
     */
    public function getEnhancedUpgradePrice(): float
    {
        return (float)($this->enhanced_license_price ?? 0);
    }

    /**
     * Get per image price
     */
    public function getPerImagePrice(): float
    {
        return $this->quantity > 0 ? $this->price / $this->quantity : 0;
    }
}

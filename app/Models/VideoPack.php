<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoPack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'quantity',
        'price',
        'discount_percent',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for active packs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Get per video price
     */
    public function getPerVideoPrice(): float
    {
        return $this->quantity > 0 ? $this->price / $this->quantity : 0;
    }

    /**
     * Calculate total price
     */
    public function calculateTotalPrice(): float
    {
        return $this->price;
    }

    /**
     * Check if this pack supports enhanced license
     * Video packs don't support enhanced license at pack level
     */
    public function supportsEnhancedLicense(): bool
    {
        return false;
    }

    /**
     * Relationship: has many resolutions
     */
    public function resolutions()
    {
        return $this->hasMany(VideoPackResolution::class, 'pack_id');
    }
}
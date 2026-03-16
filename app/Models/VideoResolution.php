<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoResolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'base_price',
        'enhanced_license_price',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'enhanced_license_price' => 'decimal:2',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for active resolutions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('sort_order');
    }

    /**
     * Calculate total price with optional enhanced license
     */
    public function calculateTotalPrice(bool $withEnhanced = false): float
    {
        $total = $this->base_price;
        
        if ($withEnhanced) {
            $total += $this->enhanced_license_price;
        }
        
        return $total;
    }

    /**
     * Check if this resolution supports enhanced license
     */
    public function supportsEnhancedLicense(): bool
    {
        return $this->enhanced_license_price > 0;
    }
}
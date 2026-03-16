<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoPackResolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'pack_id',
        'resolution_name',
        'price_per_video',
        'total_price',
        'enhanced_license_price',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'pack_id' => 'integer',
        'price_per_video' => 'decimal:2',
        'total_price' => 'decimal:2',
        'enhanced_license_price' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Relationship: belongs to video pack
     */
    public function pack()
    {
        return $this->belongsTo(VideoPack::class, 'pack_id');
    }

    /**
     * Scope for active resolutions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Calculate total price with optional enhanced license
     */
    public function calculateTotalPrice(bool $withEnhanced = false): float
    {
        $total = $this->total_price;
        
        if ($withEnhanced && $this->enhanced_license_price > 0) {
            $total += $this->enhanced_license_price;
        }
        
        return $total;
    }
}

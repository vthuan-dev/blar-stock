<?php

namespace App\Models;

use App\Constants\ManageStatus;
use App\Traits\Searchable;
use App\Traits\UniversalStatus;
use Illuminate\Database\Eloquent\Model;

class Resolution extends Model
{
    use Searchable, UniversalStatus;

    protected $fillable = ['name', 'slug', 'base_price', 'status'];
    
    protected $casts = [
        'base_price' => 'decimal:2',
        'status' => 'integer',
    ];

    public function scopeInactive($query) {
        return $query->where('status', ManageStatus::INACTIVE);
    }
    
    /**
     * Get base price for this resolution
     */
    public function getBasePrice(): float
    {
        return (float) $this->base_price;
    }
    
    /**
     * Set base price for this resolution
     */
    public function setBasePrice(float $price): void
    {
        if ($price <= 0) {
            throw new \InvalidArgumentException('Price must be greater than zero');
        }
        $this->base_price = $price;
    }
}

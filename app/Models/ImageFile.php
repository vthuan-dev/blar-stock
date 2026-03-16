<?php

namespace App\Models;

use App\Constants\ManageStatus;
use App\Traits\Searchable;
use App\Traits\UniversalStatus;
use Illuminate\Database\Eloquent\Model;

class ImageFile extends Model
{
    use UniversalStatus, Searchable;

    protected $fillable = [
        'track_id',
        'image_id',
        'resolution',
        'width',
        'height',
        'dpi',
        'format',
        'mime_type',
        'is_free',
        'status',
        'price',
        'file'
    ];

    function image() {
        return $this->belongsTo(Image::class);
    }

    function resolution() {
        return $this->belongsTo(Resolution::class);
    }

    public function scopeActive($query) {
        return $query->where('status', ManageStatus::ACTIVE);
    }

    public function scopePremium($query) {
        return $query->where('is_free', ManageStatus::PREMIUM);
    }

    public function scopeFree($query) {
        return $query->where('is_free', ManageStatus::FREE);
    }

    /**
     * Get format display (uppercase)
     */
    public function getFormatDisplayAttribute()
    {
        return strtoupper($this->format ?? 'JPG');
    }

    /**
     * Get resolution display with dimensions
     */
    public function getResolutionDisplayAttribute()
    {
        if ($this->width && $this->height) {
            return "{$this->resolution} ({$this->width}×{$this->height})";
        }
        return $this->resolution;
    }
}

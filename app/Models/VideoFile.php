<?php

namespace App\Models;

use App\Traits\UniversalStatus;
use Illuminate\Database\Eloquent\Model;

class VideoFile extends Model
{
    use UniversalStatus;

    protected $fillable = [
        'track_id',
        'image_id',
        'resolution',
        'file_path',
        'file_size',
        'width',
        'height',
        'duration',
        'bitrate',
        'price',
        'is_free',
        'status'
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'price' => 'decimal:2'
    ];

    /**
     * Relationship với video asset (bảng images)
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }

    /**
     * Scope để lấy các file active
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope để lấy theo độ phân giải
     */
    public function scopeByResolution($query, $resolution)
    {
        return $query->where('resolution', $resolution);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        if (!$this->file_size) return 'N/A';
        
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration) return 'N/A';
        
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        
        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    /**
     * Get video URL (hỗ trợ cả local và Cloudinary)
     */
    public function getVideoUrlAttribute()
    {
        $setting = bs();
        
        // Kiểm tra nếu là Cloudinary public_id
        if (strpos($this->file_path, 'blarstock_video_') === 0) {
            // Cloudinary URL
            $cloudinaryService = new \App\Services\CloudinaryVideoService();
            return $cloudinaryService->getVideoUrl($this->file_path, $this->resolution);
        }
        
        // Local storage
        if ($setting->storage_type == 1) {
            return asset('assets/stock_videos/' . $this->file_path);
        } else {
            // Cloud storage - sử dụng helper function nếu có
            return smartVideoUrl($this->file_path);
        }
    }
}
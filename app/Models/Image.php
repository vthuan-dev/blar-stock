<?php

namespace App\Models;

use App\Constants\ManageStatus;
use App\Traits\Searchable;
use App\Traits\UniversalStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use UniversalStatus, Searchable;

    protected $casts = [
        'tags'       => 'array',
        'extensions' => 'array',
        'colors'     => 'array'
    ];

    protected $fillable = [
        'user_id', 'category_id', 'image_name', 'type', 'thumb', 'video', 
        'file_type_id', 'asset_type', 'track_id', 'title', 'upload_date', 
        'image_width', 'image_height', 'extensions', 'description', 'tags', 
        'colors', 'total_like', 'is_featured', 'total_view', 'total_download', 
        'status', 'reason', 'admin_id', 'reviewer_id', 'total_earning', 'duration'
    ];

    function user() {
        return $this->belongsTo(User::class);
    }

    function admin() {
        return $this->belongsTo(Admin::class);
    }

    function reviewer() {
        return $this->belongsTo(Reviewer::class);
    }

    function fileType() {
        return $this->belongsTo(FileType::class);
    }

    function category() {
        return $this->belongsTo(Category::class);
    }

    function imageFiles() {
        return $this->hasMany(ImageFile::class);
    }

    function videoFiles() {
        return $this->hasMany(VideoFile::class);
    }

    function likes() {
        return $this->hasMany(Like::class);
    }

    function collectionImages() {
        return $this->hasMany(CollectionImage::class);
    }

    function downloads() {
        return $this->hasManyThrough(Download::class, ImageFile::class, 'image_id', 'image_file_id');
    }


    public function scopePending($query) {
        return $query->where('status', ManageStatus::IMAGE_PENDING);
    }

    public function scopeApproved($query) {
        return $query->where('status', ManageStatus::IMAGE_APPROVED);
    }

    public function scopeRejected($query) {
        return $query->where('status', ManageStatus::IMAGE_REJECTED);
    }

    public function scopeActiveCheck($query) {
        return $query->where('status', ManageStatus::IMAGE_APPROVED)->whereHas('category', fn($q) => $q->where('status', ManageStatus::ACTIVE))->whereHas('fileType', fn($q) => $q->active())->whereHas('user', fn($q) => $q->where('status', ManageStatus::ACTIVE)->where('author_status', ManageStatus::AUTHOR_APPROVED));
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            function() {
                $html = '';

                if ($this->status == ManageStatus::IMAGE_APPROVED) {
                    $html = '<span class="badge badge--success">' . trans('Approved') . '</span>';
                } elseif ($this->status == ManageStatus::IMAGE_PENDING) {
                    $html = '<span class="badge badge--warning">' . trans('Pending') . '</span>';
                } else {
                    $html = '<span class="badge badge--danger">' . trans('Rejected') . '</span>';
                }

                return $html;
            }
        );
    }
}

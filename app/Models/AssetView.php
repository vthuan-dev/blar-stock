<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetView extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'user_id',
        'session_id',
        'image_id',
        'viewed_at'
    ];

    protected $casts = [
        'viewed_at' => 'datetime'
    ];

    public function image()
    {
        return $this->belongsTo(Image::class, 'image_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

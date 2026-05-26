<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use App\Models\GalleryLike;
use App\Models\Style;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'style_id',
        'images',
        'likes',
        'views',
        'status',
        'liked_devices',
       
    ];

    protected $casts = [
        'images' => 'array',
        'likes' => 'integer',
        'views' => 'integer',
        'liked_devices' => 'array',
    ];

    public function style()
    {
        return $this->belongsTo(Style::class);
    }

    // ❌ REMOVE THIS COMPLETELY
    // public function likes()
    // {
    //     return $this->hasMany(GalleryLike::class);
    // }

    public function hasLiked($deviceId)
    {
        return in_array($deviceId, $this->liked_devices ?? []);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Style;

class VideoGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'style_id',
        'user_id',
        'liked_devices' => 'array',
        'viewed_devices' => 'array',
        'video',
        'likes',
        'views',
        'status',
    ];

    protected $casts = [
        'likes' => 'integer',
        'views' => 'integer',
    ];

    public function style()
    {
        return $this->belongsTo(Style::class);
    }

    public function getIsPublishedAttribute()
    {
        return $this->status === 'publish';
    }
    public function videos()
    {
        return $this->hasMany(VideoGalleryItem::class)->orderBy('position');
    }
    
}
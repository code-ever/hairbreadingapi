<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoGalleryItem extends Model
{
    protected $fillable = [
        'video_gallery_id',
        'video',
        'position',
    ];

    public function gallery()
    {
        return $this->belongsTo(VideoGallery::class);
    }
    
}
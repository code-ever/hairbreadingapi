<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Gallery;
use App\Models\VideoGallery;

class Style extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'amount',
        'discount',
        'timetofinish',
        'bestfor',
        'hair_included',
        'description',
    ];

    /**
     * IMAGE GALLERIES
     */
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    /**
     * VIDEO GALLERIES
     */
    public function videos()
    {
        return $this->hasMany(VideoGallery::class);
    }
}
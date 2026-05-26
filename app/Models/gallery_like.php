<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryLike extends Model
{
    use HasFactory;

    // =========================
    // TABLE NAME
    // =========================
    protected $table = 'gallery_likes';

    // =========================
    // MASS ASSIGNABLE FIELDS
    // FROM MIGRATION
    // =========================
    protected $fillable = [
        'gallery_id',
        'device_id',
    ];

    // =========================
    // TYPE CASTING (OPTIONAL BUT CLEAN)
    // =========================
    protected $casts = [
        'gallery_id' => 'integer',
        'device_id' => 'string',
    ];

    // =========================
    // RELATIONSHIP
    // =========================
    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    use HasFactory;

    protected $fillable = [
        'images',
        'caption1',
        'caption2',
        'imagetitle1',
        'imagetitle2',
        'discount',
        'discounttitle',
        'review',
        'openingtime',
        'years',
    ];

    protected $casts = [
        'images' => 'array',
    ];
}
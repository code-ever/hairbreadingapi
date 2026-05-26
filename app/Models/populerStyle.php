<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopulerStyle extends Model
{
    use HasFactory;

    protected $table = 'populer_styles';

    protected $fillable = [
        'image',
        'like',
        'title',
        'description',
        'discount',
        'amount',
        'hourstofinish',
        'goodfor',
    ];
}
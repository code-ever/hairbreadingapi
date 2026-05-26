<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyChooseUs extends Model
{
    use HasFactory;

    protected $table = 'whychooseuses';

    protected $fillable = [
        'title',
        'purpose',
    ];

    protected $casts = [
        'purpose' => 'array',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journy extends Model
{
    use HasFactory;

    protected $table = 'journies';

    protected $fillable = [
        'title',
        'subtitle',
        'year',
        'description',
    ];
}
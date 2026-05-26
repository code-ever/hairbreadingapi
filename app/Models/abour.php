<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abour extends Model
{
    use HasFactory;

    protected $table = 'abours';

    protected $fillable = [
        'image',
        'title',
        'description',
        'mission',
        'mission_description',
    ];
}
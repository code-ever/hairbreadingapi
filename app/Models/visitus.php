<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitus extends Model
{
    use HasFactory;

    protected $table = 'visituses';

    protected $fillable = [
        'open_days',
        'address',
        'number',
        'time',
        'maplink',
    ];
}
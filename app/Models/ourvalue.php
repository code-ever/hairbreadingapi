<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurValue extends Model
{
    use HasFactory;

    protected $table = 'ourvalues';

    protected $fillable = [
        'title',
        'description',
    ];
}
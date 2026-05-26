<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrequentlyAskQ extends Model
{
    use HasFactory;

    protected $table = 'frequentlyaskqs';

    protected $fillable = [
        'title',
        'description',
    ];
}
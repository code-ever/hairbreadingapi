<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeforeBook extends Model
{
    use HasFactory;

    protected $table = 'before_books';

    protected $fillable = [
        'title',
        'description',
    ];
}
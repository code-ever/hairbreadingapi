<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    use HasFactory;

    protected $table = 'footers';

    protected $fillable = [
        'address',
        'phone',
        'secondphone',
        'email',
        'openingtime',
        'tiktoklink',
        'facebooklink',
        'instagramlink',
        'telegramlink',
        'tiktokname',
        'instagramname',
        'facebookname',
    ];
}
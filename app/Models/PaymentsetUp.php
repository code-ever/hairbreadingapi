<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentsetUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'stripe_public_key',
        'stripe_secret_key',
    ];
}
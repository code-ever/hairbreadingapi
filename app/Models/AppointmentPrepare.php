<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentPrepare extends Model
{
    use HasFactory;

    protected $table = 'appointment_prepares';

    protected $fillable = [
        'title',
        'description',
    ];
}
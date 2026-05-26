<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'access_level', // ✅ ADD THIS
        'is_admin',     // (optional)
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ============================
    // 🔐 ROLE HELPERS (VERY USEFUL)
    // ============================

    public function isUser()
    {
        return $this->access_level === 'user';
    }

    public function isAdmin()
    {
        return $this->access_level === 'admin';
    }

    public function isSuperAdmin()
    {
        return $this->access_level === 'superAdmin';
    }

    public function hasAdminAccess()
    {
        return in_array($this->access_level, ['admin', 'superAdmin']);
    }
}
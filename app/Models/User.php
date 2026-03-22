<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // مهم إذا تستخدم نظام Auth
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * الحقول المسموح بالـ mass assignment
     */
    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    /**
     * الحقول المخفية عند التحويل إلى JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * الحقول التي تتحول تلقائياً إلى أنواع معينة
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
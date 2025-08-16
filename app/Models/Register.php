<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;  // Extending Authenticatable for auth features
use Illuminate\Notifications\Notifiable;

class Register extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'registers'; // If your table is not the plural of model name, specify here

    // Fillable fields to allow mass assignment
    protected $fillable = [
        'name',
        'email',
        'verification_token',
        'verified_at',
        'mobile',
        'profile_photos',
        'password',
        'is_verified',
        'user_type',
    ];

    // Hide sensitive fields from arrays and JSON
    protected $hidden = [
        'password',
        'verification_token',
    ];

    // Cast fields to native types
    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];
}

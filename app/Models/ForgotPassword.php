<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForgotPassword extends Model
{
    protected $table = 'forgot_passwords';
    public $timestamps = false; // we use only created_at

    protected $fillable = ['email', 'otp', 'created_at'];
}

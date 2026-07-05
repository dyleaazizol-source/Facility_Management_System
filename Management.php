<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // For secure login
use Illuminate\Notifications\Notifiable;

class Management extends Authenticatable
{
    use HasFactory, Notifiable;

    // Specifying the exact table from your Project 2 schema
    protected $table = 'management';
    protected $primaryKey = 'ManagementID';

    protected $fillable = [
        'FullName',
        'Username',
        'Email',
        'Password',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    public function setPasswordAttribute($value)
    {
        // Bypasses automatic background hashing checks by setting the attribute raw
        $this->attributes['Password'] = $value;
    }
}

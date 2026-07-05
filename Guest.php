<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Import this for authentication
use Illuminate\Notifications\Notifiable;

class Guest extends Authenticatable // Change "Model" to "Authenticatable"
{
    use HasFactory, Notifiable;

    // Explicitly define your custom table and primary key from Project 2
    protected $table = 'guests';
    protected $primaryKey = 'GuestID';

    /**
     * The attributes that are mass assignable.
     * This protects your database from malicious form submissions.
     */
    protected $fillable = [
        'FullName',
        'Email',
        'Username',
        'Password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * This keeps the password hidden from data lookups.
     */
    protected $hidden = [
        'Password',
        'remember_token',
    ];

        /**
     * Override the default password verification to allow plain text matching.
     */
    public function setPasswordAttribute($value)
    {
        // Bypasses automatic background hashing checks by setting the attribute raw
        $this->attributes['Password'] = $value;
    }
}


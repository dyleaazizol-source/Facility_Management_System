<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Standard Eloquent model

class Facility extends Model
{
    use HasFactory;

    protected $table = 'facilities';
    protected $primaryKey = 'FacilityID';

    protected $fillable = [
        'FacilityName',
        'FacilityStatus',
        'Location',
        'Capacity',
    ];

    
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'FacilityID', 'FacilityID');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';
    protected $primaryKey = 'BookingID';

    protected $fillable = [
        'GuestID',
        'FacilityID',
        'BookingDate',
        'BookingTime',
        'BookingStatus',
    ];


    public function guest()
    {
        return $this->belongsTo(Guest::class, 'GuestID', 'GuestID');
    }


    public function facility()
    {
        return $this->belongsTo(Facility::class, 'FacilityID', 'FacilityID');
    }
}

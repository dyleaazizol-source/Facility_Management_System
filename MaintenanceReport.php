<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceReport extends Model
{
    use HasFactory;

    protected $table = 'maintenance_reports';
    protected $primaryKey = 'ReportID';

    protected $fillable = [
        'GuestID',
        'FacilityID',
        'IssueDescription',
        'MaintenanceStatus',
    ];

    // Relationship: The report was filed by a Guest
    public function guest()
    {
        return $this->belongsTo(Guest::class, 'GuestID', 'GuestID');
    }

    // Relationship: The report focuses on a specific Facility
    public function facility()
    {
        return $this->belongsTo(Facility::class, 'FacilityID', 'FacilityID');
    }
}

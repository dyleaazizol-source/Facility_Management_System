<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\MaintenanceReport;

class AdminController extends Controller
{

    public function index()
    {

        $totalUsersCount = Guest::count();
        $totalBookingsCount = Booking::count();
        $totalFacilitiesCount = Facility::count();

        $pendingMaintenanceCount = 0;
        $pendingBookingsCount = 0;

        $recentBookings = Booking::take(4)->get();

        $recentMaintenance = MaintenanceReport::take(4)->get();

        return view('admins.dashboard', compact(
            'totalUsersCount',
            'totalBookingsCount',
            'totalFacilitiesCount',
            'pendingMaintenanceCount',
            'pendingBookingsCount',
            'recentBookings',
            'recentMaintenance'
        ));
    }


}

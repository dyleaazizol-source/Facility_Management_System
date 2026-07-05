<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingRejected;
use App\Mail\BookingApproved;
use Illuminate\Support\Facades\Auth;
use App\Models\Facility;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $guestId = Auth::guard('guest')->id();

        $totalBookings = Booking::where('GuestID', $guestId)->count();
        $availableFacilities = Facility::where('FacilityStatus', 'Available')->count();

        $maintenanceAlerts = \App\Models\MaintenanceReport::where('GuestID', $guestId)
                                ->whereIn('MaintenanceStatus', ['Pending', 'In Progress'])
                                ->count();

        $upcomingBookingsCount = Booking::where('GuestID', $guestId)
                                    ->where('BookingDate', '>=', date('Y-m-d'))
                                    ->where('BookingStatus', 'Approved')
                                    ->count();

        $upcomingBooking = Booking::where('GuestID', $guestId)
                                ->where('BookingDate', '>=', date('Y-m-d'))
                                ->where('BookingStatus', 'Approved')
                                ->with('facility')
                                ->orderBy('BookingDate', 'asc')
                                ->orderBy('BookingTime', 'asc')
                                ->first();

        return view('guest.dashboard', compact(
            'totalBookings',
            'availableFacilities',
            'maintenanceAlerts',
            'upcomingBookingsCount',
            'upcomingBooking'
        ));
    }

    public function showBookingForm()
    {

        $facilities = Facility::all()->map(function($facility) {

            $slotsTaken = Booking::where('FacilityID', $facility->FacilityID)
                ->where('BookingDate', '>=', date('Y-m-d'))
                ->whereIn('BookingStatus', ['Approved', 'Pending'])
                ->count();

            $facility->AvailableSlots = max(0, $facility->Capacity - $slotsTaken);
            return $facility;
        });

        return view('guest.bookFacility', compact('facilities'));
    }

    public function myBookings()
    {
        $guestId = Auth::guard('guest')->id();

        $bookings = Booking::where('GuestID', $guestId)
                            ->with('facility')
                            ->orderBy('BookingDate', 'desc')
                            ->get();

        return view('guest.myBookings', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'FacilityID'  => 'required|exists:facilities,FacilityID',
            'BookingDate' => 'required|date|after_or_equal:today',
            'BookingTime' => 'required',
        ]);

        $facilityId = $request->FacilityID;
        $bookingDate = $request->BookingDate;
        $bookingTime = $request->BookingTime;

        $facility = Facility::find($facilityId);

        if ($facility->FacilityStatus !== 'Available') {
            return back()->withErrors(['booking_error' => 'Booking failed! The facility slot is currently unavailable.']);
        }

        $existingBookingsCount = Booking::where('FacilityID', $facilityId)
                                        ->where('BookingDate', $bookingDate)
                                        ->where('BookingTime', $bookingTime)
                                        ->whereIn('BookingStatus', ['Approved', 'Pending'])
                                        ->count();

        if ($existingBookingsCount >= $facility->Capacity) {
            return back()->withErrors(['booking_error' => 'Booking failed! This time slot is completely unavailable.']);
        }

        Booking::create([
            'GuestID'       => Auth::guard('guest')->id(),
            'FacilityID'    => $facilityId,
            'BookingDate'   => $bookingDate,
            'BookingTime'   => $bookingTime,
            'BookingStatus' => 'Pending',
        ]);

        return back()->with('success', 'Booking successful! Your booking reservation request has been submitted.');
    }

    public function cancelBooking($id)
    {
        $booking = Booking::where('BookingID', $id)
                          ->where('GuestID', Auth::guard('guest')->id())
                          ->firstOrFail();

        $booking->delete();

        return back()->with('success', 'Booking successfully cancelled and removed from history.');
    }

    public function manageBookings()
    {
        $pendingBookings = Booking::with(['guest', 'facility'])
            ->where('BookingStatus', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $activeBookings = Booking::with(['guest', 'facility'])
            ->whereIn('BookingStatus', ['Approved', 'Checked In', 'Confirmed', 'Completed'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $today = date('Y-m-d');

        $liveUsages = Booking::with('facility')
            ->where('BookingDate', $today)
            ->where('BookingStatus', 'Checked In')
            ->get()
            ->groupBy('FacilityID')
            ->map(function ($bookings) {

                $facility = $bookings->first()->facility;

                return [
                    'name' => $facility->FacilityName ?? 'Unknown Facility',
                    'active_count' => $bookings->count(),
                    'capacity' => $facility->Capacity ?? 0
                ];
            });

        return view('admins.manageBookings', compact('pendingBookings', 'activeBookings', 'liveUsages'));
    }

    public function approveAdmin($id)
    {
        $booking = Booking::with('guest')->findOrFail($id);

        $booking->update([
            'BookingStatus' => 'Approved'
        ]);

        Mail::to($booking->guest->Email)
            ->send(new BookingApproved($booking));

        return back()->with('success', 'Booking approved successfully and email sent.');
    }

    public function rejectAdmin($id)
    {
        $booking = Booking::with('guest')->findOrFail($id);

        $booking->update([
            'BookingStatus' => 'Rejected'
        ]);

        Mail::to($booking->guest->Email)
            ->send(new BookingRejected($booking));

        return back()->with('success', 'Booking rejected and email sent.');
    }

    public function updateStatusAdmin(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['BookingStatus' => $request->BookingStatus]);
        return back()->with('success', 'Booking status updated successfully.');
    }


    public function managementReportIndex(Request $request)
    {

        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo   = $request->input('date_to', date('Y-m-t'));
        $selectedFacility = $request->input('facility', 'all');

        $facilitiesList = Facility::all();

        $query = Facility::with(['bookings' => function($q) use ($dateFrom, $dateTo) {
            $q->whereBetween('BookingDate', [$dateFrom, $dateTo]);
        }]);

        if ($selectedFacility !== 'all') {
            $query->where('FacilityID', $selectedFacility);
        }

        $facilitiesData = $query->get();

        $reports = $facilitiesData->map(function ($facility) {
            $total     = $facility->bookings->count();
            $approved  = $facility->bookings->where('BookingStatus', 'Approved')->count();
            $pending   = $facility->bookings->where('BookingStatus', 'Pending')->count();
            $rejected  = $facility->bookings->where('BookingStatus', 'Rejected')->count();

            return [
                'name'     => $facility->FacilityName,
                'total'    => $total,
                'approved' => $approved,
                'pending'  => $pending,
                'rejected' => $rejected,
            ];
        });

        $grandTotal = [
            'total'    => $reports->sum('total'),
            'approved' => $reports->sum('approved'),
            'pending'  => $reports->sum('pending'),
            'rejected' => $reports->sum('rejected'),
        ];

        if ($request->has('generate_trigger')) {
            session()->now('success', 'Report generated successfully for the selected criteria.');
        }

        return view('management.bookingReports', compact(
            'reports',
            'grandTotal',
            'dateFrom',
            'dateTo',
            'selectedFacility',
            'facilitiesList'
        ));
    }
}

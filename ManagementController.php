<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Management;
use App\Models\Booking;

class ManagementController extends Controller
{
    public function dashboard()
    {

        $totalBookings    = Booking::count();
        $approvedBookings = Booking::where('BookingStatus', 'Approved')->count();
        $pendingBookings  = Booking::where('BookingStatus', 'Pending')->count();
        $rejectedBookings = Booking::where('BookingStatus', 'Rejected')->count();
        $recentBookings   = Booking::latest()->take(5)->get();

        return view('management.dashboard', compact(
            'totalBookings',
            'approvedBookings',
            'pendingBookings',
            'rejectedBookings',
            'recentBookings'
        ));
    }

    public function showProfile()
    {
        $user = Auth::guard('management')->user();
        return view('management.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('management')->user();
        $staff = Management::find($user->ManagementID);


        if ($request->input('form_type') === 'edit_info') {
            $staff->Username = $request->Username;
            $staff->FullName = $request->FullName;

            if ($request->hasFile('profile_picture')) {
                $staff->profile_picture = $request->file('profile_picture')->store('profiles/management', 'public');
            }
            $staff->save();
            return back()->with('success', 'Profile updated!');
        }


        if ($request->input('form_type') === 'change_password') {
            if ($request->current_password !== $staff->Password) {
                return back()->withErrors(['current_password' => 'Password salah!']);
            }
            $staff->Password = $request->new_password;
            $staff->save();
            return back()->with('success', 'Password updated!');
        }
    }
}

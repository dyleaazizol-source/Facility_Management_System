<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Guest;

class ProfileController extends Controller
{
    public function showGuestProfile()
    {
        $user = Auth::guard('guest')->user();
        return view('guest.profile', compact('user'));
    }

    public function updateGuestProfile(Request $request)
    {
        $user = Auth::guard('guest')->user();
        $guest = Guest::find($user->GuestID);


        if ($request->input('form_type') === 'edit_info') {

            $request->validate([
                'Username'        => 'required|string|max:255|unique:guests,Username,' . $user->GuestID . ',GuestID',
                'FullName'        => 'required|string|max:255',
                'Email'           => 'required|string|email|max:255|unique:guests,Email,' . $user->GuestID . ',GuestID',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);


            $guest->Username = $request->Username;
            $guest->FullName = $request->FullName;
            $guest->Email = $request->Email;


            if ($request->hasFile('profile_picture')) {
                if ($guest->profile_picture && Storage::disk('public')->exists($guest->profile_picture)) {
                    Storage::disk('public')->delete($guest->profile_picture);
                }
                $guest->profile_picture = $request->file('profile_picture')->store('profiles/guests', 'public');
            }

            $guest->save();
            return redirect()->back()->with('success', 'Your profile identity information has been successfully updated!');
        }


        if ($request->input('form_type') === 'change_password') {

            $request->validate([
                'current_password' => 'required',
                'new_password'     => 'required|min:6|confirmed',
            ]);


            if ($request->current_password !== $guest->Password) {
                return redirect()->back()->withErrors(['current_password' => 'Your current authentication password does not match our records!']);
            }

            $guest->Password = $request->new_password;
            $guest->save();

            return redirect()->back()->with('success', 'Your security password configuration has been successfully updated!');
        }

        return redirect()->back();
    }

    public function showStaffProfile()
    {

        $user = Auth::guard('admin')->user();

        if (!$user) {
            $user = Auth::user();
        }

        return view('admins.profile', compact('user'));
    }

    public function updateStaffProfile(Request $request)
    {
        $user = Auth::guard('admin')->user() ?? Auth::user();


        $adminId = $user->AdminID ?? $user->id;
        $staff = \App\Models\Admin::find($adminId);

        if ($request->input('form_type') === 'edit_info') {

            $request->validate([
                'Username'        => 'required|string|max:255|unique:admins,Username,' . $adminId . ',AdminID',
                'FullName'        => 'required|string|max:255',
                'Email'           => 'required|string|email|max:255|unique:admins,Email,' . $adminId . ',AdminID',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $staff->Username = $request->Username;
            $staff->FullName = $request->FullName;
            $staff->Email    = $request->Email;

            if ($request->hasFile('profile_picture')) {
                if ($staff->profile_picture && \Illuminate\Support\Facades\Storage::disk('public')->exists($staff->profile_picture)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($staff->profile_picture);
                }
                $staff->profile_picture = $request->file('profile_picture')->store('profiles/admins', 'public');
            }

            $staff->save();
            return redirect()->back()->with('success', 'Your admin profile information has been successfully updated!');
        }

        if ($request->input('form_type') === 'change_password') {

            $request->validate([
                'current_password' => 'required',
                'new_password'     => 'required|min:6|confirmed',
            ]);


            if ($request->current_password !== $staff->Password) {
                return redirect()->back()->withErrors(['current_password' => 'Your current password does not match our records!']);
            }

            $staff->Password = $request->new_password;
            $staff->save();

            return redirect()->back()->with('success', 'Your admin password has been successfully updated!');
        }

        return redirect()->back();
    }

    public function showManagementProfile()
    {
        $user = Auth::guard('management')->user();
        return view('management.profile', compact('user'));
    }

    public function updateManagementProfile(Request $request)
    {
        $user = Auth::guard('management')->user();
        $staff = \App\Models\Management::find($user->ManagementID);


        if ($request->input('form_type') === 'edit_info') {
            $request->validate([
                'Username'        => 'required|string|max:255',
                'FullName'        => 'required|string|max:255',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $staff->Username = $request->Username;
            $staff->FullName = $request->FullName;

            if ($request->hasFile('profile_picture')) {
                if ($staff->profile_picture && Storage::disk('public')->exists($staff->profile_picture)) {
                    Storage::disk('public')->delete($staff->profile_picture);
                }
                $staff->profile_picture = $request->file('profile_picture')->store('profiles/management', 'public');
            }

            $staff->save();
            return redirect()->back()->with('success', 'Management profile updated!');
        }

        if ($request->input('form_type') === 'change_password') {
            $request->validate([
                'current_password' => 'required',
                'new_password'     => 'required|min:6|confirmed',
            ]);

            if ($request->current_password !== $staff->Password) {
                return redirect()->back()->withErrors(['current_password' => 'Your current authentication password does not match our records!']);
            }

            $staff->Password = $request->new_password;
            $staff->save();

            return redirect()->back()->with('success', 'Management password updated!');
        }

        return redirect()->back();
    }
}

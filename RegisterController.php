<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Admin;
use App\Models\Management;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {

        $inputEmail = strtolower(trim($request->Email));

        if (str_ends_with($inputEmail, '@bellavista.com')) {
            $targetTable = 'admins';
        } elseif (str_ends_with($inputEmail, '@managementbv.com')) {
            $targetTable = 'management';
        } else {
            $targetTable = 'guests';
        }


        $request->validate([
            'FullName' => 'required|string|max:255',
            'Email'    => "required|string|email|max:255|unique:{$targetTable},Email",
            'Username' => "required|string|max:255|unique:{$targetTable},Username",
            'Password' => 'required|string|min:6|confirmed',
        ], [
            'Email.unique'    => 'The email address has already been registered.',
            'Username.unique' => 'The username has already been taken.',
            'Password.confirmed' => 'The password confirmation does not match.',
        ]);


        if (str_ends_with($inputEmail, '@bellavista.com')) {
            Admin::create([
                'FullName' => $request->FullName,
                'Email'    => $request->Email,
                'Username' => $request->Username,
                'Password' => $request->Password,
            ]);
        } elseif (str_ends_with($inputEmail, '@managementbv.com')) {
            Management::create([
                'FullName' => $request->FullName,
                'Email'    => $request->Email,
                'Username' => $request->Username,
                'Password' => $request->Password,
            ]);
        } else {
            Guest::create([
                'FullName' => $request->FullName,
                'Email'    => $request->Email,
                'Username' => $request->Username,
                'Password' => $request->Password,
            ]);
        }

        return redirect()->route('login')->with('success', 'Registration successful! Please log in to your account.');
    }
}

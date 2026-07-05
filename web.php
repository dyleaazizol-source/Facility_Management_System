<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ManagementController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('aboutus');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// forgot password routes

Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'checkForgotPassword'])->name('forgot-password.check');

Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('reset-password');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password.update');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Guest Protected Routes
Route::middleware(['auth:guest'])->group(function () {

    // Profile Routes
    Route::get('/guest/profile', [ProfileController::class, 'showGuestProfile'])->name('guest.profile');
    Route::post('/guest/profile/update', [ProfileController::class, 'updateGuestProfile'])->name('guest.profile.update');

    // Dashboard Route
    Route::get('/guest/dashboard', [BookingController::class, 'index'])->name('guest.dashboard');

    // Booking Facility Routes
    Route::get('/guest/bookFacility', [BookingController::class, 'showBookingForm'])->name('guest.bookFacility');
    Route::post('/guest/bookings', [BookingController::class, 'store'])->name('guest.bookings.store');

    // My Bookings & Cancellation Routes
    Route::get('/guest/myBookings', [BookingController::class, 'myBookings'])->name('guest.myBookings');
    Route::delete('/guest/bookings/{id}/cancel', [BookingController::class, 'cancelBooking'])->name('guest.bookings.cancel');

    // Maintenance Report & Tracking Status Routes
    Route::get('/guest/maintenanceReport', [MaintenanceController::class, 'showReportForm'])->name('guest.maintenanceReport');
    Route::post('/guest/maintenanceReport', [MaintenanceController::class, 'submitReport'])->name('guest.maintenanceReport.submit');
    Route::get('/guest/maintenanceStatus', [MaintenanceController::class, 'trackReportStatus'])->name('guest.maintenanceStatus');
});

// Admin Protected Routes
Route::middleware(['auth:admin'])->group(function () {

    Route::get('/admin/profile', [ProfileController::class, 'showStaffProfile'])->name('admin.profile');
    Route::post('/admin/profile/update', [ProfileController::class, 'updateStaffProfile'])->name('admin.profile.update');

    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Manage Facility Routes
    Route::get('/manageFacility', [FacilityController::class, 'index'])->name('admin.manageFacility');
    Route::post('/manageFacility', [FacilityController::class, 'store'])->name('admin.storeFacility');
    Route::put('/manage-facility/update/{id}', [FacilityController::class, 'update'])->name('admin.updateFacility');
    Route::delete('/manage-facility/{id}', [FacilityController::class, 'destroy'])->name('admin.destroyFacility');

    // Manage Bookings Routes
    Route::get('/manageBookings', [BookingController::class, 'manageBookings'])->name('admin.manageBookings');
    Route::post('/bookings/{id}/approve', [BookingController::class, 'approveAdmin'])->name('admin.approveBooking');
    Route::post('/bookings/{id}/reject', [BookingController::class, 'rejectAdmin'])->name('admin.rejectBooking');
    Route::post('/bookings/{id}/update-status', [BookingController::class, 'updateStatusAdmin'])->name('admin.updateBookingStatus');

    // Facility Operational Status Window Link
    Route::get('/facility-status', [FacilityController::class, 'statusIndex'])->name('admin.facilityStatus');
    Route::patch('/facility-status/update/{id}', [FacilityController::class, 'updateStatus'])->name('admin.updateFacilityStatus');

    // Maintenance Reports Dashboard Layout
    Route::get('/maintenance-reports', [MaintenanceController::class, 'manageReportsAdmin'])->name('admin.maintenanceReports');
    Route::patch('/maintenance-reports/{id}/update', [MaintenanceController::class, 'updateStatusAdmin'])->name('admin.updateMaintenanceStatus');
});

// Management Protected Routes
Route::middleware(['auth:management'])->group(function () {
    Route::get('/management/profile', [ProfileController::class, 'showManagementProfile'])->name('management.profile');
    Route::post('/management/profile/update', [ProfileController::class, 'updateManagementProfile'])->name('management.profile.update');


    Route::get('/management/dashboard', [ManagementController::class, 'dashboard'])->name('management.dashboard');

    Route::get('/management/booking-reports', [BookingController::class, 'managementReportIndex'])->name('management.bookingReports');
});

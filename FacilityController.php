<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;

class FacilityController extends Controller
{
    /**
     * Paparkan senarai semua fasiliti.
     */
    public function index()
    {
        $facilities = Facility::all();
        return view('admins.manageFacility', compact('facilities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'facility_name' => 'required|string|max:255',
            'location'      => 'required|string|max:255',
            'capacity'      => 'required|integer|min:1',
        ]);

        $facility = new Facility();
        $facility->FacilityName = $request->facility_name;
        $facility->Location     = $request->location;
        $facility->Capacity     = $request->capacity;
        $facility->FacilityStatus = 'Available';
        $facility->save();

        return redirect()->route('admin.manageFacility')->with('success', 'Successful! Add facility has been recorded.');
    }

    /**
     * Kemas kini data fasiliti (Fungsi Edit).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'facility_name' => 'required|string|max:255',
            'location'      => 'required|string|max:255',
            'capacity'      => 'required|integer|min:1',
        ]);

        $facility = Facility::where('FacilityID', $id)->firstOrFail();
        $facility->FacilityName = $request->facility_name;
        $facility->Location     = $request->location;
        $facility->Capacity     = $request->capacity;
        $facility->save();

        return redirect()->route('admin.manageFacility')->with('success', 'Successful! Update facility details completed.');
    }

    /**
     * Padam fasiliti dari sistem (Fungsi Delete).
     */
    public function destroy($id)
    {
        $facility = Facility::where('FacilityID', $id)->firstOrFail();
        $facility->delete();

        return redirect()->route('admin.manageFacility')->with('success', 'The facility has been successfully deleted from records.');
    }

    /**
     * =========================================
     * FACILITY STATUS METHODS
     * =========================================
     */
    public function statusIndex()
    {
        $facilities = Facility::all();
        return view('admins.facilityStatus', compact('facilities'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Available,Maintenance,Booked,Pending',
        ]);

        $facility = Facility::where('FacilityID', $id)->firstOrFail();
        // BETULKAN DI SINI: Tukar Status -> FacilityStatus
        $facility->FacilityStatus = $request->status;
        $facility->save();

        return redirect()->route('admin.facilityStatus')->with('success', 'Successful! Facility operational status updated.');
    }
}

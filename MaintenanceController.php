<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\MaintenanceReport;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function showReportForm()
    {
        $facilities = Facility::all();
        return view('guest.maintenanceReport', compact('facilities'));
    }

    public function trackReportStatus()
    {
        $guestId = Auth::guard('guest')->id();

        // Fetch records submitted by this guest with associated facility data
        $reports = MaintenanceReport::where('GuestID', $guestId)
                                    ->with('facility')
                                    ->orderBy('created_at', 'desc')
                                    ->get();

        return view('guest.maintenanceStatus', compact('reports'));
    }

    public function submitReport(Request $request)
    {
        $request->validate([
            'facility_id' => 'required',
            'description' => 'required|string|max:1000',
        ]);

        $report = new MaintenanceReport();
        $report->GuestID           = Auth::guard('guest')->id();
        $report->FacilityID        = $request->input('facility_id');
        $report->IssueDescription  = $request->input('description');
        $report->MaintenanceStatus = 'Pending'; // Stored cleanly in English
        $report->save();

        return back()->with('success', 'Your maintenance report has been successfully submitted!');
    }

    public function manageReportsAdmin()
    {
        $reports = MaintenanceReport::with('facility')->orderBy('created_at', 'desc')->get();
        return view('admins.maintenanceReports', compact('reports'));
    }

    public function updateStatusAdmin(Request $request, $id)
    {
        $report = MaintenanceReport::findOrFail($id);

        // 2. Kemaskini status dengan data dari dropdown (name="status")
        $report->MaintenanceStatus = $request->status;

        // 3. Simpan ke dalam database
        $report->save();

        // 4. Redirect kembali ke halaman asal
        return redirect()->back()->with('success', 'Maintenance Status successfully updated!');

    }

}

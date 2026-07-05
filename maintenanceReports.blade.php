<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Reports | Bella Vista Resort</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="brand-section">
                <div class="bv-brand-logo">🌴</div>
                <h2 class="brand-title">Bella Vista</h2>
                <h5 class="brand-subtitle">Langkawi Resort</h5>
            </div>
            <hr class="bv-sidebar-divider">
            <div class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item"><i class="bi bi-grid-1x2-fill"></i> Admin Dashboard</a>
                <a href="{{ route('admin.manageFacility') }}" class="nav-item"><i class="bi bi-building"></i> Manage Facilities</a>
                <a href="{{ route('admin.manageBookings') }}" class="nav-item"><i class="bi bi-journal-text"></i> Manage Bookings</a>
                <a href="{{ route('admin.facilityStatus') }}" class="nav-item"><i class="bi bi-gear"></i> Facility Status</a>
                <a href="{{ route('admin.maintenanceReports') }}" class="nav-item active"><i class="bi bi-tools"></i> Maintenance Reports</a>
            </div>
        </div>
        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-left"></i> Logout</button>
            </form>
        </div>
    </div>

    <main class="main-content">
        <header class="top-profile-header">
            <div class="welcome-msg">
                <h1>Maintenance Reports</h1>
                <p>Manage and track facility repair requests.</p>
            </div>
            <a href="{{ route('admin.profile') }}" class="admin-profile-badge" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div class="avatar-circle-top" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #233427; color: white; font-weight: bold;">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr(Auth::user()->Username, 0, 1)) }}
                    @endif
                </div>
                <span class="username-display-text" style="font-weight: 500; color: #2d3748; background: #eec; padding: 6px 14px; border-radius: 20px; font-size: 14px;">
                    {{ Auth::user()->Username }}
                </span>
            </a>
        </header>

        @if(session('success'))
            <div class="alert-success" style="padding: 10px; background: #d4edda; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <section class="workspace-table-container">
            <div class="table-header-row">
                <h2>Pending Maintenance Requests</h2>
            </div>

            <table class="admin-data-table maintenance-reports-table">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Facility Name</th>
                        <th>Issue Description</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports ?? [] as $report)
                    <tr>
                        <td><code class="report-id-tag">{{ $report->ReportID }}</code></td>
                        <td>{{ $report->facility->FacilityName ?? 'N/A' }}</td>
                        <td class="issue-description-cell">{{ $report->IssueDescription }}</td>
                        <td>
                            <span class="status-badge status-{{ strtolower($report->Status) }}">
                                {{ $report->MaintenanceStatus }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.updateMaintenanceStatus', $report->ReportID) }}" method="POST" style="display:flex; gap:10px;">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="select-lifecycle-dropdown">
                                    <option value="Pending" {{ $report->Status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Resolved" {{ $report->Status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="Rejected" {{ $report->Status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                <button type="submit" class="btn-save-status">Save</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px;">No maintenance reports found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>

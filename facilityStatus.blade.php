<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Facility Operational Status</title>
    <link class="fluid-css" rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link class="fluid-css" rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .status-select { padding: 6px 12px; border-radius: 20px; font-weight: 500; font-size: 13px; border: 1px solid #ccc; outline: none; cursor: pointer; }
        .btn-save-status { background-color: #233427; color: white; border: none; padding: 6px 15px; border-radius: 20px; font-size: 13px; cursor: pointer; transition: background 0.2s; }
        .btn-save-status:hover { background-color: #162218; }
        .badge-status { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .status-Available { background-color: #d4edda; color: #155724; }
        .status-Maintenance { background-color: #fff3cd; color: #856404; }
        .status-Booked { background-color: #f8d7da; color: #721c24; }
        .status-Pending { background-color: #e2e3e5; color: #383d41; }
    </style>
    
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
                <a href="{{ route('admin.facilityStatus') }}" class="nav-item active"><i class="bi bi-gear"></i> Facility Status</a>
                <a href="{{ route('admin.maintenanceReports') }}" class="nav-item"><i class="bi bi-tools"></i> Maintenance Reports</a>
            </div>
        </div>
        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-left"></i> Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-profile-header">
            <div class="welcome-msg">
                <h1>Facility Live Status Update</h1>
                <p>Monitor all records and dynamic visibility across the admin and guest dashboards.</p>
            </div>
            <a href="{{ route('admin.profile') }}" class="admin-profile-badge" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div class="avatar-circle-top" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #233427; color: white; font-weight: bold;">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    @endif
                </div>
                <span class="username-display-text" style="font-weight: 500; color: #2d3748; background: #eec; padding: 6px 14px; border-radius: 20px; font-size: 14px;">
                    {{ Auth::user()->Username }}
                </span>
            </a>
        </div>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 6px; font-weight: 500;">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        <h2 class="section-title-label">Live Operational Facilities</h2>

        <div class="workspace-table-container full-width-table-card">
            <table class="admin-data-table facilities-list-table">
                <thead>
                    <tr>
                        <th style="width: 20%;">FACILITY ID</th>
                        <th style="width: 30%;">FACILITY NAME</th>
                        <th style="width: 20%;">CURRENT BADGE</th>
                        <th style="width: 30%; text-align: center;">SET OPERATIONAL STATE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facilities ?? [] as $facility)
                        <tr>
                            <td class="facility-id-cell">{{ $facility->FacilityID }}</td>
                            <td class="facility-name-cell" style="font-weight: 500;">{{ $facility->FacilityName }}</td>
                            <td>
                                <span class="badge-status status-{{ $facility->FacilityStatus ?? 'Available' }}">
                                    ● {{ $facility->FacilityStatus ?? 'Available' }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.updateFacilityStatus', $facility->FacilityID) }}" method="POST" style="display: flex; gap: 10px; justify-content: center; align-items: center;">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="status-select">
                                        <option value="Available" {{ ($facility->FacilityStatus == 'Available') ? 'selected' : '' }}>Available</option>
                                        <option value="Maintenance" {{ ($facility->FacilityStatus == 'Maintenance') ? 'selected' : '' }}>Maintenance</option>
                                        <option value="Booked" {{ ($facility->FacilityStatus == 'Booked') ? 'selected' : '' }}>Booked</option>
                                        <option value="Pending" {{ ($facility->FacilityStatus == 'Pending') ? 'selected' : '' }}>Pending</option>
                                    </select>

                                    <button type="submit" class="btn-save-status">
                                        <i class="bi bi-bookmark-check"></i> Save Changes
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #7d776f; padding: 20px 0;">No facilities found to monitor status.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

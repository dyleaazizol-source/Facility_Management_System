<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Maintenance Status</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="brand-section">
                <div class="bv-brand-logo">🌴</div>
                <h2 class="bv-brand-title">Bella Vista</h2>
                <p class="bv-brand-subtitle">Langkawi Resort</p>
            </div>

            <div class="nav-menu">
                <a href="{{ route('guest.dashboard') }}" class="nav-item">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('guest.bookFacility') }}" class="nav-item">
                    <i class="bi bi-calendar-plus-fill"></i> Book Facility
                </a>
                <a href="{{ route('guest.myBookings') }}" class="nav-item">
                    <i class="bi bi-folder-fill"></i> My Bookings
                </a>
                <a href="{{ route('guest.maintenanceReport') }}" class="nav-item">
                    <i class="bi bi-wrench-adjustable"></i> Maintenance Report
                </a>
                <a href="{{ route('guest.maintenanceStatus') }}" class="nav-item active">
                    <i class="bi bi-clipboard-data-fill"></i> Track Maintenance Status
                </a>
            </div>

        </div>
        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-profile-header">
            <div class="welcome-msg">
                <h1>Maintenance History</h1>
                <p>Track the structural status and progress logs of your submitted issue reports.</p>
            </div>
            <a href="{{ route('guest.profile') }}" class="profile-badge-trigger" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div class="avatar-circle-top" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #233427; color: white; font-weight: bold;">
                    @if(Auth::guard('guest')->user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::guard('guest')->user()->profile_picture) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr(Auth::guard('guest')->user()->Username, 0, 1)) }}
                    @endif
                </div>

                <span class="username-display-text" style="font-weight: 500; color: #2d3748; background: #f3f4f6; padding: 6px 14px; border-radius: 20px;">
                    {{ Auth::guard('guest')->user()->Username }}
                </span>
            </a>
        </div>

        <div style="margin-bottom: 20px;">
            <a href="{{ route('guest.maintenanceReport') }}" style="text-decoration: none; color: #2d3e26; font-weight: 600;"><i class="bi bi-arrow-left"></i> File a New Report</a>
        </div>

        <div class="table-card-wrapper">
            @if($reports->isEmpty())
                <p class="empty-bookings-notice">You have not submitted any maintenance issue reports yet.</p>
            @else
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No.</th>
                            <th>Facility</th>
                            <th>Issue Description</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $index => $report)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $report->facility->FacilityName }}</td>
                            <td>{{ Str::limit($report->IssueDescription, 60) }}</td>
                            <td>{{ $report->created_at->format('d M Y') }}</td>
                            <td>
                                @php
                                    $status = $report->MaintenanceStatus;
                                @endphp

                                <span class="status-pill
                                    {{ $status == 'Resolved' ? 'status-resolved' : '' }}
                                    {{ $status == 'Pending' ? 'status-pending' : '' }}
                                    {{ $status == 'Rejected' ? 'status-rejected' : '' }}">
                                    ● {{ $status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="status-legend" style="display: flex; gap: 24px; margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(0,0,0,0.05); font-size: 0.85rem;">
                <span style="font-weight: 700; color: #7d776f; text-transform: uppercase; letter-spacing: 0.5px;">Status Guide:</span>

                <div class="legend-item" style="display: inline-flex; align-items: center; gap: 8px;">
                    <span class="dot" style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; background-color: #fff3cd; border: 1px solid #856404;"></span>
                    <span style="font-weight: 500; color: #4a4741;">Pending</span>
                </div>

                <div class="legend-item" style="display: inline-flex; align-items: center; gap: 8px;">
                    <span class="dot" style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; background-color: #d4edda; border: 1px solid #155724;"></span>
                    <span style="font-weight: 500; color: #4a4741;">Resolved</span>
                </div>

                <div class="legend-item" style="display: inline-flex; align-items: center; gap: 8px;">
                    <span class="dot" style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; background-color: #fce4e4; border: 1px solid #9c3333;"></span>
                    <span style="font-weight: 500; color: #4a4741;">Rejected</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

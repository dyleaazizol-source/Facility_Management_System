<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Manage Bookings</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        .alert-success-banner {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }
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
                <a href="{{ route('admin.dashboard') }}" class="nav-item">
                    <i class="bi bi-grid-1x2-fill"></i> Admin Dashboard
                </a>
                <a href="{{ route('admin.manageFacility') }}" class="nav-item">
                    <i class="bi bi-building"></i> Manage Facilities
                </a>
                <a href="{{ route('admin.manageBookings') }}" class="nav-item active">
                    <i class="bi bi-journal-text"></i> Manage Bookings
                </a>
                <a href="{{ route('admin.facilityStatus') }}" class="nav-item">
                    <i class="bi bi-gear"></i> Facility Status
                </a>
                <a href="{{ route('admin.maintenanceReports') }}" class="nav-item">
                    <i class="bi bi-tools"></i> Maintenance Reports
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
                <h1>Manage Bookings</h1>
                <p>Monitor live facility usage, approve incoming requests, and manage execution cycles.</p>
            </div>
            <a href="{{ route('admin.profile') }}" class="admin-profile-badge" style="display: flex; align-items: center; gap: 10px; text-decoration: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">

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

        <!-- NOTIFICATION BANNER DISPLAY -->
        @if(session('success'))
            <div class="alert-success-banner">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(!$liveUsages->isEmpty())
            <div class="live-usage-status-row" style="margin-bottom: 25px;">
                @foreach($liveUsages as $usage)
                    @php
                        // Kira peratusan penggunaan untuk tentukan warna badge secara dinamik
                        $percentage = $usage['capacity'] > 0 ? ($usage['active_count'] / $usage['capacity']) * 100 : 0;
                    @endphp

                    <div class="usage-pill-card">
                        <div class="usage-meta-text">
                            <label>{{ strtoupper($usage['name']) }} USAGE</label>
                            <p>{{ $usage['active_count'] }} / {{ $usage['capacity'] }} Guests Active</p>
                        </div>

                        @if($percentage >= 90)
                            <span class="usage-badge-pill state-danger">Near Limit</span>
                        @else
                            <span class="usage-badge-pill state-normal">Active</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="bookings-section-header">
            <i class="bi bi-bell-fill" style="color: #df9a44; font-size: 1.2rem;"></i> New Booking Requests
        </h2>

        <div class="workspace-table-container full-width-table-card gap-bottom-block">
            <table class="admin-data-table vertical-align-middle-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">ID</th>
                        <th style="width: 18%;">USER NAME</th>
                        <th style="width: 25%;">FACILITY REQUESTED</th>
                        <th style="width: 25%;">DATE & TIME</th>
                        <th style="width: 10%;">CURRENT STATUS</th>
                        <th style="width: 10%; text-align: center;">REVIEW OPTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingBookings as $booking)
                        <tr>
                            <td class="booking-id-tag">#BK-{{ sprintf('%04d', $booking->BookingID) }}</td>
                            <td style="font-weight: 500;">{{ $booking->guest->FullName ?? 'Unknown Guest' }}</td>
                            <td>{{ $booking->facility->FacilityName ?? 'Unknown Facility' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->BookingDate)->format('d M Y') }},
                                {{ \Carbon\Carbon::parse($booking->BookingTime)->format('h:i A') }}
                            </td>
                            <td><span class="status-badge status-pending">{{ $booking->BookingStatus }}</span></td>
                            <td class="action-buttons-cell">
                                <form action="{{ route('admin.approveBooking', $booking->BookingID) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-review-action approve-action-btn">
                                        <i class="bi bi-check-lg"></i> Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.rejectBooking', $booking->BookingID) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-review-action reject-action-btn" onclick="return confirm('Are you sure you want to reject this booking request?')">
                                        <i class="bi bi-x-lg"></i> Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #a39e96; padding: 30px 0;">No new booking requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h2 class="bookings-section-header">
            <i class="bi bi-gear-wide-connected" style="color: #b19ffb; font-size: 1.2rem;"></i> Active Booking Status Lifecycle
        </h2>

        <div class="workspace-table-container full-width-table-card">
            <table class="admin-data-table vertical-align-middle-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">ID</th>
                        <th style="width: 18%;">USER NAME</th>
                        <th style="width: 25%;">FACILITY</th>
                        <th style="width: 25%;">SCHEDULE</th>
                        <th style="width: 10%;">CURRENT STATUS</th>
                        <th style="width: 10%;">UPDATE STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeBookings as $booking)
                        <tr>
                            <td class="booking-id-tag">#BK-{{ sprintf('%04d', $booking->BookingID) }}</td>
                            <td style="font-weight: 500;">{{ $booking->guest->FullName ?? 'Unknown Guest' }}</td>
                            <td>{{ $booking->facility->FacilityName ?? 'Unknown Facility' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->BookingDate)->format('d M Y') }},
                                {{ \Carbon\Carbon::parse($booking->BookingTime)->format('h:i A') }}
                            </td>
                            <td>
                                <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $booking->BookingStatus)) }}">
                                    {{ $booking->BookingStatus }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.updateBookingStatus', $booking->BookingID) }}" method="POST">
                                    @csrf
                                    <select name="BookingStatus" class="select-lifecycle-dropdown" onchange="if(confirm('Are you sure you want to update this booking status?')) { this.form.submit(); } else { location.reload(); }">
                                        <option value="Approved" {{ $booking->BookingStatus == 'Approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="Checked In" {{ $booking->BookingStatus == 'Checked In' ? 'selected' : '' }}>Checked In</option>
                                        <option value="Completed" {{ $booking->BookingStatus == 'Completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #a39e96; padding: 30px 0;">No active bookings currently running.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

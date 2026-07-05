<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - My Bookings</title>

    <!-- Global Base Framework Layout Core -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">

    <!-- Bootstrap Icons Vector Library -->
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
                <a href="{{ route('guest.myBookings') }}" class="nav-item active">
                    <i class="bi bi-folder-fill"></i> My Bookings
                </a>
                <a href="{{ route('guest.maintenanceReport') }}" class="nav-item">
                    <i class="bi bi-wrench-adjustable"></i> Maintenance Report
                </a>
                <a href="{{ route('guest.maintenanceStatus') }}" class="nav-item">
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
        <!-- BAHAGIAN HEADER YANG DIKEMASKINI -->
        <div class="top-profile-header">
            <div class="welcome-msg">
                <h1>My Bookings</h1>
                <p>View your booking history and status.</p>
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

        <div class="table-card-wrapper">
            @if($bookings->isEmpty())
                <p class="empty-bookings-notice">You haven't made any facility requests yet.</p>
            @else
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No.</th>
                            <th>Facility</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="facility-name-cell">{{ $booking->facility->FacilityName }}</td>
                                <td>{{ date('d M Y', strtotime($booking->BookingDate)) }}</td>
                                <td>{{ date('h:i A', strtotime($booking->BookingTime)) }} - {{ date('h:i A', strtotime($booking->BookingTime . ' +2 hours')) }}</td>
                                <td>
                                    @if($booking->BookingStatus === 'Approved')
                                        <span class="status-pill status-approved">Approved</span>
                                    @elseif($booking->BookingStatus === 'Pending')
                                        <span class="status-pill status-pending">Pending</span>
                                    @else
                                        <span class="status-pill status-rejected">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    @if($booking->BookingStatus === 'Pending' || $booking->BookingStatus === 'Approved')
                                        <form action="{{ route('guest.bookings.cancel', $booking->BookingID) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-cancel-action" style="background-color: #e53e3e; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;" onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</button>
                                        </form>
                                    @else
                                        <span class="text-muted-dash">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="status-legend">
            <span>Status Guide:</span>
            <div class="legend-item"><span class="dot dot-approved"></span> Approved</div>
            <div class="legend-item"><span class="dot dot-pending"></span> Pending</div>
            <div class="legend-item"><span class="dot dot-rejected"></span> Rejected</div>
        </div>
    </div>

</body>
</html>

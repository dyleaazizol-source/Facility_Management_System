<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Book Facility</title>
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
                <a href="{{ route('guest.bookFacility') }}" class="nav-item active">
                    <i class="bi bi-calendar-plus-fill"></i> Book Facility
                </a>
                <a href="{{ route('guest.myBookings') }}" class="nav-item">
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
        <div class="top-profile-header">
            <div class="welcome-msg">
                <h1>Book a Facility</h1>
                <p>Choose your preferred facility and book now.</p>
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

        @if (session('success'))
            <div class="toast-alert toast-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('booking_error'))
            <div class="toast-alert toast-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first('booking_error') }}
            </div>
        @endif

        <div class="booking-workspace-grid">
            <div class="section-card-wrapper">
                <h3>Available Facilities</h3>

                @php
                    $facilityImages = [
                        'Resort Fitness Gym' => 'gym.jpg',
                        'Swimming Pool' => 'pool.jpg',
                        'Self-Service Laundry Room' => 'laundry.jpg',
                        'Spa Room' => 'spa.jpg',
                        'Meeting Room' => 'meetingroom.jpg',
                        'Ball Room' => 'ballroom.jpg',
                    ];
                @endphp

                <div class="facilities-cards-row">
                    @foreach($facilities as $facility)
                        <div class="facility-visual-card" id="card-{{ $facility->FacilityID }}" onclick="selectFacility('{{ $facility->FacilityID }}')">
                            <div class="facility-card-img">
                                @if(isset($facilityImages[$facility->FacilityName]))
                                    <img src="{{ asset('images/facilities/' . $facilityImages[$facility->FacilityName]) }}" alt="{{ $facility->FacilityName }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                @else
                                    <div style="background: linear-gradient(135deg, #718096, #4a5568); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; text-align: center; padding: 10px; width: 100%; height: 100%; border-radius: 12px;">
                                        {{ $facility->FacilityName }}
                                    </div>
                                @endif
                            </div>

                            <div class="facility-card-name">{{ $facility->FacilityName }}</div>

                            @if($facility->FacilityStatus !== 'Available' || $facility->AvailableSlots <= 0)
                                <div class="status-pill-unavail" style="background-color: #e53e3e; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; display: inline-block; margin-top: 5px;">Unavailable</div>
                            @else
                                <div class="status-pill-avail" style="background-color: #38a169; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; display: inline-block; margin-top: 5px;">Available</div>
                            @endif

                            <div class="facility-slots-count" style="font-size: 12px; color: #718096; margin-top: 5px;">
                                Booking Slots Left: <strong>{{ $facility->AvailableSlots }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="section-card-wrapper">
                <h3 style="color: var(--text-main); font-size: 15px; margin-bottom: 20px;">Booking Details</h3>

                <form action="{{ route('guest.bookings.store') }}" method="POST">
                    @csrf

                    <div class="input-form-group">
                        <label for="FacilityID">Facility</label>
                        <select name="FacilityID" id="FacilityID" class="form-select-menu" required onchange="syncCardSelection(this.value)">
                            <option value="">-- Select Active Asset Location --</option>
                            @foreach($facilities as $facility)
                                <option value="{{ $facility->FacilityID }}">
                                    {{ $facility->FacilityName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-form-group">
                        <label for="BookingDate">Date</label>
                        <input type="date" id="BookingDate" name="BookingDate" class="form-input-date" min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="input-form-group">
                        <label for="BookingTime">Time</label>
                        <select name="BookingTime" id="BookingTime" class="form-select-menu" required>
                            <option value="">-- Select Hours Window --</option>
                            <option value="08:00:00">08:00 AM - 10:00 AM</option>
                            <option value="10:00:00">10:00 AM - 12:00 PM</option>
                            <option value="14:00:00">02:00 PM - 04:00 PM</option>
                            <option value="16:00:00">04:00 PM - 06:00 PM</option>
                            <option value="20:00:00">08:00 PM - 10:00 PM</option>
                        </select>
                    </div>

                    <div class="input-form-group">
                        <label for="GuestsCount">Guests / People</label>
                        <input type="number" id="GuestsCount" name="GuestsCount" class="form-input-text" min="1" placeholder="2" value="2">
                    </div>

                    <button type="submit" class="btn-execute-booking">Book Now</button>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bookFacility.js') }}"></script>
</body>
</html>

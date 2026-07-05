<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Report Maintenance</title>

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
                <a href="{{ route('guest.maintenanceReport') }}" class="nav-item active">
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
                <h1>Report Maintenance</h1>
                <p>Report any facility issues for quick action.</p>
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

        <div class="maintenance-workspace-grid" style="display: flex; gap: 40px; align-items: flex-start; margin-top: 20px;">

            <div class="form-card-wrapper" style="flex: 1; max-width: 600px; background: #f3eee6; border-radius: 20px; padding: 40px; box-shadow: none;">

                @if(session('success'))
                    <div class="toast-alert toast-success" style="background-color: #e2ede0; color: #2d3e26; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-weight: 500; display: flex; align-items: center; gap: 10px; border: 1px solid #c3dec1;">
                        <span>✔</span> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('guest.maintenanceReport.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 25px;">
                    @csrf

                    <div class="input-form-group" style="display: flex; flex-direction: column; gap: 10px;">
                        <label for="facility_id" style="font-weight: bold; font-size: 13px; color: #6d6962; text-transform: uppercase; letter-spacing: 0.5px;">SELECT FACILITY</label>

                        <select name="facility_id" id="facility_id" style="width: 100%; padding: 15px; padding-right: 40px; border: 1px solid #e1dbcf; border-radius: 12px; background-color: #ffffff; font-size: 15px; color: #2d3e26; outline: none; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%236d6962%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 15px top 50%; background-size: 12px auto; cursor: pointer;" required>
                            <option value="" disabled selected>Choose facility</option>
                            @foreach($facilities as $facility)
                                <option value="{{ $facility->FacilityID }}">{{ $facility->FacilityName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-form-group" style="display: flex; flex-direction: column; gap: 10px;">
                        <label for="description" style="font-weight: bold; font-size: 13px; color: #6d6962; text-transform: uppercase; letter-spacing: 0.5px;">PROBLEM DESCRIPTION</label>
                        <textarea name="description" id="description" placeholder="Describe the problem in detail..." style="width: 100%; min-height: 120px; padding: 15px; border: 1px solid #e1dbcf; border-radius: 12px; background-color: #ffffff; font-size: 15px; color: #2d3e26; resize: none; outline: none; font-family: inherit;" required></textarea>
                    </div>

                    <div style="margin-top: 5px;">
                        <button type="submit" class="btn-submit-report" style="width: 100%; padding: 16px; background-color: #2d3e26; color: #ffffff; border: none; border-radius: 12px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background-color 0.2s; letter-spacing: 0.3px;">
                            <i class="bi bi-wrench"></i> Submit Report
                        </button>
                    </div>
                </form>
            </div>

            <div class="facility-graphics-panel" style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; align-self: center;">
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <img src="{{ asset('images/clipboard.png') }}" alt="Operations" style="width: 90px; height: 80px; opacity: 0.65;">
                    <img src="{{ asset('images/wrench.png') }}" alt="Maintenance" style="width: 90px; height: 80px; opacity: 0.65;">
                </div>
                <p style="color: #6d6962; font-family: 'Playfair Display', Georgia, serif; font-size: 20px; margin: 0;">Facility Operations</p>
            </div>

        </div>
    </div>

</body>
</html>

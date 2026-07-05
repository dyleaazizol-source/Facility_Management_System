<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Profile</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <style>
        /* Theme Override for Management (Using your dark green palette) */
        .theme-management {
            background-color: #f4f6f4;
        }
        .theme-management .profile-card {
            border-top: 4px solid #233427;
        }
        .theme-management .btn-save {
            background-color: #233427;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        .theme-management .btn-save:hover {
            background-color: #162219;
        }
        .theme-management .avatar-circle {
            background-color: #233427;
        }

        /* Hidden states for form toggle sections */
        .mode-section { display: none; }
        .mode-section.active { display: block; }
        .btn-group-row { display: flex; gap: 15px; margin-top: 20px; }
        .btn-secondary-action { background-color: #555; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-secondary-action:hover { background-color: #333; }
    </style>
</head>
<body class="theme-management">

    <div class="profile-wrapper">
        <div class="header-container">
            <a href="javascript:void(0);" onclick="handleBackAction()" class="btn-back" title="Go Back">
                ←
            </a>
            <div class="profile-header" style="margin-bottom: 0;">
                <h1 id="page-title">Management Account Settings</h1>
                <p id="page-subtitle">View and update your primary management information and operational security password profile.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-container alert-success" style="background-color: #d4edda; color: #155724; padding: 12px; margin-bottom: 20px; border-radius: 5px;">
                ✔ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-container alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 12px; margin-bottom: 20px; border-radius: 5px;">
                <ul style="margin: 0; padding-left: 15px;">
                    @foreach($errors->all() as $error)
                        <li>⚠ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="overview-mode" class="mode-section active">
            <div class="split-grid">
                <div class="profile-card" style="grid-column: span 2;">
                    <h3 class="card-title">Management Profile Overview</h3>

                    <div class="avatar-box" style="display: flex; align-items: center; gap: 20px; margin-bottom: 25px;">
                        <div class="avatar-circle" style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; font-weight: bold;">
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                {{ strtoupper(substr($user->Username, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <h2 style="margin:0; color:#2d3748;">{{ $user->FullName }}</h2>
                            <p style="margin:2px 0 0 0; color:#718096; text-transform: uppercase; font-size: 14px; font-weight: bold;">Role: Management {{ $user->role }}</p>
                        </div>
                    </div>

                    <div class="input-group" style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Username</label>
                        <input type="text" value="{{ $user->Username }}" disabled style="background:#eee; cursor:not-allowed; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Full Name</label>
                        <input type="text" value="{{ $user->FullName }}" disabled style="background:#eee; cursor:not-allowed; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 20px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Email Address</label>
                        <input type="email" value="{{ $user->Email }}" disabled style="background:#eee; cursor:not-allowed; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>

                    <div class="btn-group-row">
                        <button type="button" class="btn-save" onclick="switchMode('edit-info')">✏️ Edit Information</button>
                        <button type="button" class="btn-secondary-action" onclick="switchMode('change-password')">🔒 Change Password</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="edit-info-mode" class="mode-section">
            <form action="{{ route('management.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="form_type" value="edit_info">

                <div class="profile-card">
                    <h3 class="card-title">Modify Management Details</h3>

                    <div class="avatar-box" style="display: flex; align-items: center; gap: 20px; margin-bottom: 25px;">
                        <div class="avatar-circle" style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; font-weight: bold;">
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                {{ strtoupper(substr($user->Username, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <label style="margin-bottom:5px; font-weight:bold; display:block;">Upload New Avatar</label>
                            <input type="file" name="profile_picture" accept="image/*" class="avatar-input">
                        </div>
                    </div>

                    <div class="input-group" style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Username</label>
                        <input type="text" name="Username" value="{{ old('Username', $user->Username) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Full Name</label>
                        <input type="text" name="FullName" value="{{ old('FullName', $user->FullName) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 20px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Email Address</label>
                        <input type="email" name="Email" value="{{ old('Email', $user->Email) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>

                    <div class="btn-group-row">
                        <button type="submit" class="btn-save">💾 Update Details</button>
                        <button type="button" class="btn-secondary-action" onclick="switchMode('overview')">Cancel</button>
                    </div>
                </div>
            </form>
        </div>

        <div id="change-password-mode" class="mode-section">
            <form action="{{ route('management.profile.update') }}" method="POST">
                @csrf
                <input type="hidden" name="form_type" value="change_password">

                <div class="profile-card">
                    <h3 class="card-title">Security Passcode Configuration</h3>

                    <div class="input-group" style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Current Authentication Password</label>
                        <input type="password" name="current_password" placeholder="••••••••" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">New Allocation Password</label>
                        <input type="password" name="new_password" placeholder="Minimum 6 characters" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 20px;">
                        <label style="display:block; font-weight:600; margin-bottom:5px;">Confirm Allocated Password</label>
                        <input type="password" name="new_password_confirmation" placeholder="Repeat new password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>

                    <div class="btn-group-row">
                        <button type="submit" class="btn-save">🔒 Update Password</button>
                        <button type="button" class="btn-secondary-action" onclick="switchMode('overview')">Cancel</button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <script>
        let currentMode = 'overview';

        function switchMode(mode) {
            currentMode = mode;

            document.getElementById('overview-mode').classList.remove('active');
            document.getElementById('edit-info-mode').classList.remove('active');
            document.getElementById('change-password-mode').classList.remove('active');

            const title = document.getElementById('page-title');
            const subtitle = document.getElementById('page-subtitle');

            if(mode === 'overview') {
                document.getElementById('overview-mode').classList.add('active');
                title.innerText = "Management Account Settings";
                subtitle.innerText = "View and update your primary management information and operational security password profile.";
            } else if(mode === 'edit-info') {
                document.getElementById('edit-info-mode').classList.add('active');
                title.innerText = "Edit Management Information";
                subtitle.innerText = "Modify your system management account username, full name, and email options below.";
            } else if(mode === 'change-password') {
                document.getElementById('change-password-mode').classList.add('active');
                title.innerText = "Change Management Password";
                subtitle.innerText = "Provide your existing authentication passcode to allocate a safe new operational system password.";
            }
        }

        function handleBackAction() {
            if (currentMode !== 'overview') {
                switchMode('overview');
            } else {
                window.location.href = "{{ route('management.dashboard') }}";
            }
        }
    </script>
</body>
</html>

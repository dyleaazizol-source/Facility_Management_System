<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Create Account</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bv-login-body">

    <!-- Left Brand Sidebar -->
    <div class="bv-login-sidebar">
        <div class="bv-brand-section">
            <div class="bv-brand-logo">🌴</div>
            <h1 class="bv-brand-title">Bella Vista</h1>
            <p class="bv-brand-subtitle">Langkawi Resort</p>
        </div>
        <hr class="bv-sidebar-divider">
        <div class="bv-login-nav">
            <!-- DIKEMASKINI: Menggunakan named route untuk halaman awam -->
            <a href="{{ route('home') }}" class="bv-nav-link"><i class="bi bi-house-door-fill"></i> Home</a>
            <a href="{{ route('about') }}" class="bv-nav-link"><i class="bi bi-info-circle-fill"></i> About Us</a>
            <a href="{{ route('contact') }}" class="bv-nav-link"><i class="bi bi-telephone-fill"></i> Contact</a>
        </div>
    </div>

    <!-- Main View Workspace Area -->
    <div class="bv-login-content">
        <div class="bv-auth-card bv-register-card">
            <h2>Create Your Account</h2>
            <p class="bv-auth-subtitle">Fill in the details below to get started.</p>

            <!-- PAPARAN ERROR MESSAGE JIKA INVALID / INCOMPLETE INFO / USERNAME EXIST -->
            @if ($errors->any())
                <div class="bv-error-box" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; border: 1px solid #f5c6cb;">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <div class="bv-form-row">
                    <div class="bv-input-group split-field">
                        <label for="FullName">FULL NAME</label>
                        <input type="text" id="FullName" name="FullName" placeholder="Enter your full name" value="{{ old('FullName') }}" required>
                    </div>
                    <div class="bv-input-group split-field">
                        <label for="Username">USERNAME</label>
                        <input type="text" id="Username" name="Username" placeholder="Create a username" value="{{ old('Username') }}" required>
                    </div>
                </div>

                <div class="bv-input-group">
                    <label for="Email">EMAIL</label>
                    <input type="email" id="Email" name="Email" placeholder="Enter your email address" value="{{ old('Email') }}" required>
                </div>

                <div class="bv-form-row">
                    <div class="bv-input-group split-field">
                        <label for="Password">PASSWORD</label>
                        <input type="password" id="Password" name="Password" placeholder="Create a password" required>
                    </div>
                    <div class="bv-input-group split-field">
                        <label for="Password_confirmation">CONFIRM PASSWORD</label>
                        <input type="password" id="Password_confirmation" name="Password_confirmation" placeholder="Confirm your password" required>
                    </div>
                </div>

                <button type="submit" class="bv-btn-login">Register</button>
            </form>

            <div class="bv-register-prompt">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </div>

</body>
</html>

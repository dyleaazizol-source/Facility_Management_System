<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Bella Vista Langkawi Resort</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bv-login-body">

    <div class="bv-login-sidebar">
        <div class="bv-brand-section">
            <div class="bv-brand-logo">🌴</div>
            <h1 class="bv-brand-title">Bella Vista</h1>
            <p class="bv-brand-subtitle">Langkawi Resort</p>
        </div>
        <hr class="bv-sidebar-divider">
        <div class="bv-login-nav">
            <a href="{{ route('home') }}" class="bv-nav-link"><i class="bi bi-house-door-fill"></i> Home</a>
            <a href="{{ route('about') }}" class="bv-nav-link"><i class="bi bi-info-circle-fill"></i> About Us</a>
            <a href="{{ route('contact') }}" class="bv-nav-link"><i class="bi bi-telephone-fill"></i> Contact</a>
        </div>
    </div>

    <div class="bv-login-content">
        <div class="bv-auth-card">
            <h2>Reset Password</h2>
            <p class="bv-auth-subtitle">Set your new password below.</p>

            @if ($errors->any())
                <div class="bv-error-box" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; border: 1px solid #f5c6cb;">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('reset-password.update') }}" method="POST">
                @csrf

                <div class="bv-input-group">
                    <label>EMAIL</label>
                    <input type="email" value="{{ session('reset_email') }}" readonly>
                </div>

                <div class="bv-input-group">
                    <label for="password">NEW PASSWORD</label>
                    <input type="password" id="password" name="password" placeholder="Enter new password" required>
                </div>

                <div class="bv-input-group">
                    <label for="password_confirmation">CONFIRM PASSWORD</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password" required>
                </div>

                <button type="submit" class="bv-btn-login">Reset Password</button>
            </form>

            <div class="bv-register-prompt">
                <a href="{{ url('/login') }}">Back to Login</a>
            </div>
        </div>
    </div>

</body>
</html>

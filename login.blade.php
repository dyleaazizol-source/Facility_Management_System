<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Login</title>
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
            <!-- DIKEMASKINI: Menggunakan named route untuk halaman awam -->
            <a href="{{ route('home') }}" class="bv-nav-link"><i class="bi bi-house-door-fill"></i> Home</a>
            <a href="{{ route('about') }}" class="bv-nav-link"><i class="bi bi-info-circle-fill"></i> About Us</a>
            <a href="{{ route('contact') }}" class="bv-nav-link"><i class="bi bi-telephone-fill"></i> Contact</a>
        </div>
    </div>

    <div class="bv-login-content">
        <div class="bv-auth-card">
            <h2>Welcome Back!</h2>
            <p class="bv-auth-subtitle">Login to your account.</p>

            <!-- PAPARAN SUCCESS MESSAGE SELEPAS BERJAYA REGISTER -->
            @if (session('success'))
                <div class="bv-success-box" style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; border: 1px solid #c3e6cb;">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            <!-- PAPARAN ERROR MESSAGE JIKA INVALID CREDENTIALS -->
            @if ($errors->any())
                <div class="bv-error-box" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; border: 1px solid #f5c6cb;">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="bv-input-group">
                    <label for="username">USERNAME</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" value="{{ old('username') }}" required>
                </div>

                <div class="bv-input-group">
                    <div class="bv-label-row">
                        <label for="password">PASSWORD</label>
                        <a href="{{ route('forgot-password') }}" class="bv-forgot-link">Forgot Password?</a>
                    </div>
                    <div class="bv-password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <button type="submit" class="bv-btn-login">Login</button>
            </form>

            <div class="bv-register-prompt">
                Don't have an account? <a href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </div>

</body>
</html>

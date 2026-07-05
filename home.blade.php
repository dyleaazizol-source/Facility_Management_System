<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* CSS khusus untuk halaman depan ini akan diletakkan di fail CSS utama anda */
    </style>
</head>
<body>

    <!-- --- NAVBAR (CLEAN & MINIMALIST) --- -->
    <nav class="public-navbar">
        <div class="nav-container">
            <!-- Bahagian kiri dikosongkan sepenuhnya, tiada lagi teks atau emoji -->
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link active">Home</a>
                <a href="{{ route('about') }}" class="nav-link">About Us</a>
                <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                <a href="{{ route('login') }}" class="nav-btn-login">Login</a>
            </div>
        </div>
    </nav>

    <!-- --- HERO SECTION WITH EMBEDDED LOGO --- -->
    <header class="hero-section">
        <div class="hero-overlay">
            <div class="hero-content">
                <!-- Ikon pokok kelapa diletakkan di sini sebagai kepala agung penjenamaan -->
                <div class="hero-brand-icon">🌴</div>
                <span class="hero-brand-sub">BELLA VISTA RESORT</span>
                <h1>Experience Luxury & Serenity</h1>
                <p>Welcome to Bella Vista Langkawi Resort, your paradise gateway to the Jewel of Kedah.</p>
                <a href="{{ route('login') }}" class="hero-cta-btn">Book Your Facility Now <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </header>

    <section class="features-section">
        <div class="section-title">
            <h2>Our World-Class Facilities</h2>
            <p>Enjoy premium comfort with our top-tier resort architectures.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <i class="bi bi-water"></i>
                <h3>Swimming Pool</h3>
                <p>Relax by our iconic infinity pool overlooking the breathtaking ocean view.</p>
            </div>
            <div class="feature-card">
                <i class="bi bi-shield-check"></i>
                <h3>24/7 Maintenance</h3>
                <p>Your comfort is secured with our real-time active maintenance team.</p>
            </div>
            <div class="feature-card">
                <i class="bi bi-cup-hot"></i>
                <h3>Sea-view Restaurant</h3>
                <p>Dine with local cuisines crafted beautifully by our finest chefs.</p>
            </div>
        </div>
    </section>

    <footer class="public-footer">
        <p>&copy; 2026 Bella Vista Langkawi Resort. All Rights Reserved.</p>
    </footer>

</body>
</html>

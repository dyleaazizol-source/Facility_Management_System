<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Bella Vista Langkawi Resort</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <nav class="public-navbar">
        <div class="nav-container">
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Home</a>
                <a href="{{ route('about') }}" class="nav-link active">About Us</a>
                <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                <a href="{{ route('login') }}" class="nav-btn-login">Login</a>
            </div>
        </div>
    </nav>

    <main class="page-wrapper">

        <!-- Hero Section -->
        <section class="about-hero">
            <h1>Welcome to Bella Vista Langkawi Resort</h1>
            <p>Where luxury, comfort and unforgettable experiences come together.</p>
        </section>

        <!-- About -->
        <section class="about-container">

            <div class="about-card">
                <h2><i class="bi bi-building"></i> About Bella Vista</h2>

                <p>
                    Bella Vista Langkawi Resort is a tropical beachfront resort located on the beautiful
                    island of Langkawi, Malaysia. We provide guests with a relaxing holiday experience
                    through comfortable accommodation, premium facilities and outstanding hospitality.
                </p>

                <p>
                    Our Facility Management System allows guests to conveniently book resort facilities,
                    monitor booking status and submit maintenance requests online, ensuring a smooth and
                    enjoyable stay.
                </p>
            </div>

            <div class="info-grid">

                <div class="info-card">
                    <i class="bi bi-bullseye"></i>
                    <h3>Our Mission</h3>
                    <p>
                        To provide exceptional hospitality while delivering a seamless digital experience
                        through smart facility management.
                    </p>
                </div>

                <div class="info-card">
                    <i class="bi bi-eye"></i>
                    <h3>Our Vision</h3>
                    <p>
                        To become one of Malaysia's leading smart resorts by integrating modern technology
                        with world-class guest services.
                    </p>
                </div>

                <div class="info-card">
                    <i class="bi bi-stars"></i>
                    <h3>Our Values</h3>
                    <p>
                        Excellence, Integrity, Innovation and Customer Satisfaction are the core values
                        that guide our services every day.
                    </p>
                </div>

            </div>

            <div class="feature-section">

                <h2>Why Choose Bella Vista?</h2>

                <div class="feature-grid">

                    <div class="feature-card">
                        <i class="bi bi-water"></i>
                        <h4>Beachfront Resort</h4>
                        <p>Enjoy stunning sea views and peaceful surroundings.</p>
                    </div>

                    <div class="feature-card">
                        <i class="bi bi-calendar-check"></i>
                        <h4>Smart Booking</h4>
                        <p>Book resort facilities online anytime and anywhere.</p>
                    </div>

                    <div class="feature-card">
                        <i class="bi bi-tools"></i>
                        <h4>Quick Maintenance</h4>
                        <p>Report facility issues easily with real-time status updates.</p>
                    </div>

                    <div class="feature-card">
                        <i class="bi bi-people-fill"></i>
                        <h4>Friendly Staff</h4>
                        <p>Dedicated staff committed to making every stay memorable.</p>
                    </div>

                </div>

            </div>

        </section>

    </main>

    <footer class="public-footer">
        <p>&copy; 2026 Bella Vista Langkawi Resort. All Rights Reserved.</p>
    </footer>

</body>
</html>

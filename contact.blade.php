<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Bella Vista Langkawi Resort</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="fixed-screen-body">

    <!-- --- NAVBAR --- -->
    <nav class="public-navbar">
        <div class="nav-container">
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Home</a>
                <a href="{{ route('about') }}" class="nav-link">About Us</a>
                <a href="{{ route('contact') }}" class="nav-link active">Contact</a>
                <a href="{{ route('login') }}" class="nav-btn-login">Login</a>
            </div>
        </div>
    </nav>

    <!-- --- MAIN CONTENT (FIT SCREEN) --- -->
    <main class="contact-screen-wrapper">
        <div class="contact-center-container">
            <div class="contact-info-card text-center">
                <h2>Get In Touch</h2>
                <p class="contact-subtitle">Have any questions regarding our facility booking? Reach out directly to our help desk.</p>

                <hr class="contact-divider">

                <div class="info-list">
                    <div class="info-item-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="info-text">
                            <h4>Resort Address</h4>
                            <span>Persiaran Muda 2, Kuah, 07000 Langkawi, Kedah, Malaysia.</span>
                        </div>
                    </div>

                    <div class="info-item-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="info-text">
                            <h4>Phone Number</h4>
                            <span>+60 4-966 2800</span>
                        </div>
                    </div>

                    <div class="info-item-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="info-text">
                            <h4>Email Reservations</h4>
                            <span>reservations@bellavista.com.my</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- --- FOOTER --- -->
    <footer class="public-footer">
        <p>&copy; 2026 Bella Vista Langkawi Resort. All Rights Reserved.</p>
    </footer>

</body>
</html>

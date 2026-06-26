<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE</div>
        <ul class="nav-links">
            <li><a href="home.php" class="active">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="roombook.php">Booking</a></li>
            <?php if(isset($_SESSION['user_logged_in']) || isset($_SESSION['admin_logged_in'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="loginpage.php">Login / Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Experience Unmatched Luxury</h1>
            <p class="hero-subtitle">Discover a world of elegance, comfort, and impeccable service at the Grand Luxe Hotel.</p>
            <a href="rooms.html" class="btn btn-primary">Explore Rooms</a>
            <a href="roombook.php" class="btn btn-outline" style="margin-left: 1rem;">Book Now</a>
        </div>
    </header>

    <section class="section">
        <div class="grid-2">
            <div>
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Hotel View" style="width: 100%; border-radius: 12px; box-shadow: var(--glass-shadow);">
            </div>
            <div class="glass-container">
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">Welcome to Grand Luxe</h2>
                <p style="line-height: 1.8; color: rgba(255,255,255,0.8); margin-bottom: 1.5rem;">
                    Situated in the heart of the city, Grand Luxe offers a seamless blend of modern luxury and classic elegance. 
                    From our world-class amenities to our breathtaking views, every detail is designed to provide you with an unforgettable stay.
                </p>
                <div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <h3 style="color: var(--text-light); font-size: 1.5rem;">500+</h3>
                        <p style="color: var(--secondary-color); font-size: 0.9rem; text-transform: uppercase;">Luxury Rooms</p>
                    </div>
                    <div>
                        <h3 style="color: var(--text-light); font-size: 1.5rem;">4</h3>
                        <p style="color: var(--secondary-color); font-size: 0.9rem; text-transform: uppercase;">Restaurants</p>
                    </div>
                </div>
                <a href="about.html" class="btn btn-outline">Discover More</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3 style="color: var(--secondary-color); font-family: var(--font-heading);">GRAND LUXE</h3>
                <p style="color: rgba(255,255,255,0.7); line-height: 1.6; font-size: 0.9rem;">
                    Experience the pinnacle of luxury and comfort in our meticulously designed rooms and suites.
                </p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="home.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="rooms.html">Rooms & Suites</a></li>
                    <li><a href="roombook.php">Book a Room</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <ul class="footer-links" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                    <li>📍 123 Luxury Avenue, Metropolis</li>
                    <li>📞 +1 (555) 123-4567</li>
                    <li>✉️ reservations@grandluxe.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 Grand Luxe Hotel Management System. All rights reserved.
        </div>
    </footer>
</body>
</html>

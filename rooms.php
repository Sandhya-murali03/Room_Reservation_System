<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Rooms & Suites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE</div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="rooms.php" class="active">Rooms</a></li>
            <li><a href="roombook.php">Booking</a></li>
            <?php if(isset($_SESSION['user_logged_in']) || isset($_SESSION['admin_logged_in'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="loginpage.php">Login / Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <header class="hero" style="height: 50vh; min-height: 400px; background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');">
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 3rem;">Rooms & Suites</h1>
            <p class="hero-subtitle">Your private sanctuary of comfort and style.</p>
        </div>
    </header>

    <section class="section">
        <h2 class="section-title">Select Your Experience</h2>
        <div class="grid-3">
            
            <!-- Room 1 -->
            <div class="glass-card">
                <div class="room-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Superior Non-AC" class="room-img">
                </div>
                <div class="room-details">
                    <h3 style="color: var(--text-light);">Superior Non-AC Room</h3>
                    <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 0.5rem;">Cozy and well-ventilated rooms designed for short stays with maximum comfort.</p>
                    <div class="room-price">$50 <span style="font-size: 0.9rem; color: rgba(255,255,255,0.6); font-weight: normal; font-family: var(--font-body);">/ night</span></div>
                    <a href="roombook.php?type=non_ac" class="btn btn-outline" style="width: 100%; text-align: center;">Book Now</a>
                </div>
            </div>

            <!-- Room 2 -->
            <div class="glass-card">
                <div class="room-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Premium AC Room" class="room-img">
                </div>
                <div class="room-details">
                    <h3 style="color: var(--text-light);">Premium AC Room</h3>
                    <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 0.5rem;">Spacious air-conditioned rooms featuring modern amenities and city views.</p>
                    <div class="room-price">$80 <span style="font-size: 0.9rem; color: rgba(255,255,255,0.6); font-weight: normal; font-family: var(--font-body);">/ night</span></div>
                    <a href="roombook.php?type=ac" class="btn btn-outline" style="width: 100%; text-align: center;">Book Now</a>
                </div>
            </div>

            <!-- Room 3 -->
            <div class="glass-card">
                <div class="room-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Deluxe Room" class="room-img">
                </div>
                <div class="room-details">
                    <h3 style="color: var(--text-light);">Deluxe Room</h3>
                    <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 0.5rem;">Elevated luxury with premium furnishings, minibar, and complimentary breakfast.</p>
                    <div class="room-price">$120 <span style="font-size: 0.9rem; color: rgba(255,255,255,0.6); font-weight: normal; font-family: var(--font-body);">/ night</span></div>
                    <a href="roombook.php?type=deluxe" class="btn btn-outline" style="width: 100%; text-align: center;">Book Now</a>
                </div>
            </div>

            <!-- Room 4 -->
            <div class="glass-card">
                <div class="room-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Executive Suite" class="room-img">
                </div>
                <div class="room-details">
                    <h3 style="color: var(--text-light);">Executive Suite</h3>
                    <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 0.5rem;">The ultimate luxury experience featuring a separate living area, jacuzzi, and butler service.</p>
                    <div class="room-price">$250 <span style="font-size: 0.9rem; color: rgba(255,255,255,0.6); font-weight: normal; font-family: var(--font-body);">/ night</span></div>
                    <a href="roombook.php?type=suite" class="btn btn-primary" style="width: 100%; text-align: center;">Book Now</a>
                </div>
            </div>

        </div>
    </section>

    <footer>
        <div class="footer-bottom" style="margin-top: 0; padding-top: 2rem;">
            &copy; 2026 Grand Luxe Hotel Management System. All rights reserved.
        </div>
    </footer>
</body>
</html>

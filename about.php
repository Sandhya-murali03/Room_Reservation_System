<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | About Us</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE</div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php" class="active">About</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="roombook.php">Booking</a></li>
            <?php if(isset($_SESSION['user_logged_in']) || isset($_SESSION['admin_logged_in'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="loginpage.php">Login / Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <header class="hero" style="height: 50vh; min-height: 400px;">
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 3rem;">About Grand Luxe</h1>
            <p class="hero-subtitle">Defining hospitality through elegance and personalized service.</p>
        </div>
    </header>

    <section class="section">
        <div class="grid-2">
            <div class="glass-container">
                <h2 style="margin-bottom: 1rem;">Our Mission & Vision</h2>
                <p style="color: rgba(255,255,255,0.8); line-height: 1.8; margin-bottom: 1.5rem;">
                    To provide our guests with an unforgettable experience defined by uncompromising luxury, impeccable service, and a commitment to sustainability. We envision Grand Luxe as the premier destination for discerning travelers worldwide.
                </p>
                <p style="color: rgba(255,255,255,0.8); line-height: 1.8;">
                    Founded in 2010, we have spent over a decade perfecting the art of hospitality. Every detail, from the thread count of our linens to the curated menus in our restaurants, is designed with your utmost comfort in mind.
                </p>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1542314831-c6a4d27ce66f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Hotel Interior" style="width: 100%; border-radius: 12px; box-shadow: var(--glass-shadow);">
            </div>
        </div>
    </section>

    <section class="section" style="background: rgba(0,0,0,0.2);">
        <h2 class="section-title">Hotel Facilities</h2>
        <div class="grid-3">
            <div class="glass-card" style="padding: 2rem; text-align: center;">
                <h3 style="margin-bottom: 1rem; color: var(--text-light);">Infinity Pool</h3>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Temperature-controlled infinity pool offering panoramic city views.</p>
            </div>
            <div class="glass-card" style="padding: 2rem; text-align: center;">
                <h3 style="margin-bottom: 1rem; color: var(--text-light);">Spa & Wellness</h3>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Rejuvenate your senses with our world-class spa treatments.</p>
            </div>
            <div class="glass-card" style="padding: 2rem; text-align: center;">
                <h3 style="margin-bottom: 1rem; color: var(--text-light);">Fine Dining</h3>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Award-winning chefs crafting exquisite culinary masterpieces.</p>
            </div>
            <div class="glass-card" style="padding: 2rem; text-align: center;">
                <h3 style="margin-bottom: 1rem; color: var(--text-light);">Fitness Center</h3>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">State-of-art gymnasium open 24/7 for your convenience.</p>
            </div>
            <div class="glass-card" style="padding: 2rem; text-align: center;">
                <h3 style="margin-bottom: 1rem; color: var(--text-light);">Conference Rooms</h3>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Fully equipped business centers for all your corporate needs.</p>
            </div>
            <div class="glass-card" style="padding: 2rem; text-align: center;">
                <h3 style="margin-bottom: 1rem; color: var(--text-light);">Valet Parking</h3>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Complimentary secure valet parking for all our esteemed guests.</p>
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

<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Register</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-section { min-height: 80vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 450px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE</div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="roombook.php">Booking</a></li>
            <li><a href="loginpage.php">Login</a></li>
        </ul>
    </nav>

    <section class="login-section">
        <div class="glass-container login-card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: 2rem; color: var(--text-light);">Create Account</h2>
                <p style="color: rgba(255,255,255,0.6); margin-top: 0.5rem;">Join Grand Luxe</p>
            </div>
            
            <form action="register_process.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="register" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign Up</button>
                <p style="text-align: center; margin-top: 1rem; color: rgba(255,255,255,0.6);">Already have an account? <a href="loginpage.php" style="color: var(--secondary-color);">Login here</a></p>
            </form>
            
            <?php
            if(isset($_GET['error'])) {
                echo '<p style="color: #e74c3c; text-align: center; margin-top: 1rem; padding: 0.5rem; background: rgba(231, 76, 60, 0.1); border-radius: 4px;">Email already exists or invalid data.</p>';
            }
            ?>
        </div>
    </section>

    <footer>
        <div class="footer-bottom" style="margin-top: 0; padding-top: 2rem;">
            &copy; 2026 Grand Luxe Hotel Management System. All rights reserved.
        </div>
    </footer>
</body>
</html>

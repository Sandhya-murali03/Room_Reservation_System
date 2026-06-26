<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-section {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 450px;
        }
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
            <li><a href="loginpage.php" class="active">Login</a></li>
        </ul>
    </nav>

    <section class="login-section">
        <div class="glass-container login-card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: 2rem; color: var(--text-light);">Welcome Back</h2>
                <p style="color: rgba(255,255,255,0.6); margin-top: 0.5rem;">Secure User & Admin Access</p>
            </div>
            
            <form action="log.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
                <p style="text-align: center; margin-top: 1rem; color: rgba(255,255,255,0.6);">Don't have an account? <a href="register.php" style="color: var(--secondary-color);">Register here</a></p>
            </form>
            
            <?php
            if(isset($_GET['error'])) {
                echo '<p style="color: #e74c3c; text-align: center; margin-top: 1rem; padding: 0.5rem; background: rgba(231, 76, 60, 0.1); border-radius: 4px;">Invalid Credentials. Please try again.</p>';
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

<?php
session_start();
if(!isset($_SESSION['user_logged_in'])) {
    header("Location: loginpage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Room Booking</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE</div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="roombook.php" class="active">Booking</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <header class="hero" style="height: 40vh; min-height: 300px;">
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 3rem;">Reserve Your Stay</h1>
            <p class="hero-subtitle">Complete the form below to secure your luxury experience.</p>
        </div>
    </header>

    <section class="section">
        <div class="glass-container" style="max-width: 800px; margin: 0 auto;">
            <?php
            if(isset($_GET['success'])) {
                echo '<div style="background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center; border: 1px solid #2ecc71;">Booking Successful! We look forward to hosting you.</div>';
            }
            if(isset($_GET['error'])) {
                echo '<div style="background: rgba(231, 76, 60, 0.2); color: #e74c3c; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center; border: 1px solid #e74c3c;">An error occurred. Please try again.</div>';
            }
            
            $preselected_type = isset($_GET['type']) ? $_GET['type'] : '';
            ?>
            
            <form action="room.php" method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age" class="form-control" min="18" required>
                    </div>
                </div>
                
                <div class="grid-2">
                    <div class="form-group">
                        <label for="aadhaar">Aadhaar Number</label>
                        <input type="text" id="aadhaar" name="aadhaar" class="form-control" pattern="[0-9]{12}" title="12 digit Aadhaar number" required>
                    </div>
                    <div class="form-group">
                        <label for="pan">PAN Number</label>
                        <input type="text" id="pan" name="pan" class="form-control" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Valid PAN format (e.g. ABCDE1234F)" required>
                    </div>
                </div>
                
                <div class="grid-2">
                    <div class="form-group">
                        <label for="room_type">Select Room Type</label>
                        <select id="room_type" name="room_type" class="form-control" required>
                            <option value="Superior Non-AC" <?php echo ($preselected_type == 'non_ac') ? 'selected' : ''; ?>>Superior Non-AC ($50/night)</option>
                            <option value="Premium AC" <?php echo ($preselected_type == 'ac') ? 'selected' : ''; ?>>Premium AC ($80/night)</option>
                            <option value="Deluxe" <?php echo ($preselected_type == 'deluxe') ? 'selected' : ''; ?>>Deluxe Room ($120/night)</option>
                            <option value="Suite" <?php echo ($preselected_type == 'suite') ? 'selected' : ''; ?>>Executive Suite ($250/night)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="staff_id">Select Room Service Staff</label>
                        <select id="staff_id" name="staff_id" class="form-control" required>
                            <option value="">-- Choose Your Staff --</option>
                            <?php
                            $conn = new mysqli("localhost", "root", "", "luxury_hotel");
                            if (!$conn->connect_error) {
                                $result = $conn->query("SELECT id, name, role FROM hotel_staff WHERE role IN ('Housekeeping', 'Chef')");
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='".$row['id']."'>".$row['name']." (".$row['role'].")</option>";
                                }
                                $conn->close();
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="grid-2">
                    <div class="form-group">
                        <label for="check_in">Check-In Date</label>
                        <input type="date" id="check_in" name="check_in" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="check_out">Check-Out Date</label>
                        <input type="date" id="check_out" name="check_out" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="days">Number of Days</label>
                    <input type="number" id="days" name="days" class="form-control" min="1" required>
                </div>
                
                <button type="submit" name="book" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Confirm Booking</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="footer-bottom" style="margin-top: 0; padding-top: 2rem;">
            &copy; 2026 Grand Luxe Hotel Management System. All rights reserved.
        </div>
    </footer>
    
    <script>
        // Auto-calculate days based on dates
        document.getElementById('check_out').addEventListener('change', calculateDays);
        document.getElementById('check_in').addEventListener('change', calculateDays);
        
        function calculateDays() {
            const checkIn = new Date(document.getElementById('check_in').value);
            const checkOut = new Date(document.getElementById('check_out').value);
            
            if(checkIn && checkOut && checkOut > checkIn) {
                const diffTime = Math.abs(checkOut - checkIn);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                document.getElementById('days').value = diffDays;
            }
        }
    </script>
</body>
</html>

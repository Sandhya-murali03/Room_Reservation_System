<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: loginpage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Room Bookings</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE <span style="font-size: 0.8rem; color: var(--text-light); font-family: var(--font-body);">ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="hotelstaff.php">Staff</a></li>
            <li><a href="checking.php" class="active">Bookings</a></li>
            <li><a href="billing.php">Billing</a></li>
            <li><a href="logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem;">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <div class="admin-header">
            <h2 style="color: var(--text-light);">Current Bookings</h2>
        </div>

        <?php
        if(isset($_GET['success'])) {
            echo '<div style="background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #2ecc71;">Booking status updated successfully.</div>';
        }
        if(isset($_GET['error'])) {
            echo '<div style="background: rgba(231, 76, 60, 0.2); color: #e74c3c; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #e74c3c;">An error occurred. Please try again.</div>';
        }
        ?>

        <div class="glass-container">
            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Guest Name</th>
                            <th>Room Type</th>
                            <th>Assigned Staff</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $conn = new mysqli("localhost", "root", "", "luxury_hotel");
                        if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
                        
                        $sql = "SELECT rb.*, hs.name as staff_name FROM room_booking rb LEFT JOIN hotel_staff hs ON rb.staff_id = hs.id ORDER BY rb.id DESC";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $status_class = ($row["status"] == 'Booked') ? 'badge-success' : 'badge-warning';
                                $staff_display = $row["staff_name"] ? $row["staff_name"] : "Not Selected";
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td>" . $row["room_type"] . "</td>";
                                echo "<td>" . $staff_display . "</td>";
                                echo "<td>" . $row["check_in"] . "</td>";
                                echo "<td>" . $row["check_out"] . "</td>";
                                echo "<td><span class='badge {$status_class}'>" . $row["status"] . "</span></td>";
                                echo "<td>";
                                if($row["status"] == 'Booked') {
                                    echo "<form action='check.php' method='POST' style='display:inline;'>
                                            <input type='hidden' name='booking_id' value='".$row["id"]."'>
                                            <button type='submit' name='checkout' class='btn btn-outline' style='padding: 0.3rem 0.8rem; font-size: 0.8rem;'>Check Out</button>
                                          </form>";
                                } else {
                                    echo "<span style='color: rgba(255,255,255,0.5);'>Checked Out</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align: center; color: rgba(255,255,255,0.5);'>No active bookings</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>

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
    <title>Grand Luxe Hotel | Staff Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE <span style="font-size: 0.8rem; color: var(--text-light); font-family: var(--font-body);">ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="hotelstaff.php" class="active">Staff</a></li>
            <li><a href="checking.php">Bookings</a></li>
            <li><a href="billing.php">Billing</a></li>
            <li><a href="logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem;">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <div class="admin-header">
            <h2 style="color: var(--text-light);">Staff Directory</h2>
            <button class="btn btn-primary" onclick="document.getElementById('addStaffModal').style.display='block'">+ Add New Staff</button>
        </div>

        <?php
        if(isset($_GET['success'])) {
            echo '<div style="background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #2ecc71;">Staff member added successfully.</div>';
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
                            <th>Name</th>
                            <th>Role</th>
                            <th>Shift</th>
                            <th>Salary</th>
                            <th>Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $conn = new mysqli("localhost", "root", "", "luxury_hotel");
                        if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
                        
                        $sql = "SELECT * FROM hotel_staff";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td><span class='badge badge-success'>" . $row["role"] . "</span></td>";
                                echo "<td>" . $row["shift"] . "</td>";
                                echo "<td>$" . $row["salary"] . "</td>";
                                echo "<td>" . $row["contact"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align: center; color: rgba(255,255,255,0.5);'>No staff records found</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Staff Modal (Simplified with CSS) -->
    <div id="addStaffModal" style="display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.8); backdrop-filter: blur(5px);">
        <div class="glass-container" style="max-width: 500px; margin: 10% auto; position: relative;">
            <span onclick="document.getElementById('addStaffModal').style.display='none'" style="position: absolute; right: 2rem; top: 1.5rem; color: var(--text-light); font-size: 1.5rem; cursor: pointer;">&times;</span>
            <h3 style="margin-bottom: 1.5rem; color: var(--text-light);">Add New Staff</h3>
            
            <form action="hotel.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="Manager">Manager</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Housekeeping">Housekeeping</option>
                        <option value="Chef">Chef</option>
                        <option value="Security">Security</option>
                    </select>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Shift</label>
                        <select name="shift" class="form-control" required>
                            <option value="Morning">Morning (6AM - 2PM)</option>
                            <option value="Evening">Evening (2PM - 10PM)</option>
                            <option value="Night">Night (10PM - 6AM)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Salary ($)</label>
                        <input type="number" name="salary" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact" class="form-control" required>
                </div>
                <button type="submit" name="add_staff" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Save Record</button>
            </form>
        </div>
    </div>

</body>
</html>

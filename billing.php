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
    <title>Grand Luxe Hotel | Billing</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE <span style="font-size: 0.8rem; color: var(--text-light); font-family: var(--font-body);">ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="hotelstaff.php">Staff</a></li>
            <li><a href="checking.php">Bookings</a></li>
            <li><a href="billing.php" class="active">Billing</a></li>
            <li><a href="logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem;">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <div class="admin-header">
            <h2 style="color: var(--text-light);">Generate Bill</h2>
        </div>

        <div class="grid-2">
            <!-- Form to Generate Bill -->
            <div class="glass-container">
                <h3 style="margin-bottom: 1.5rem; color: var(--secondary-color);">Calculate Cost</h3>
                <form action="bill.php" method="POST">
                    <div class="form-group">
                        <label>Select Booking</label>
                        <select name="booking_id" class="form-control" required>
                            <option value="">-- Select Active Booking --</option>
                            <?php
                            $conn = new mysqli("localhost", "root", "", "luxury_hotel");
                            $result = $conn->query("SELECT id, name, room_type, days FROM room_booking WHERE status = 'Booked' OR status = 'Checked Out'");
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='".$row['id']."'>ID: ".$row['id']." - ".$row['name']." (".$row['room_type'].")</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Room Cost ($)</label>
                            <input type="number" step="0.01" name="room_cost" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Food Cost ($)</label>
                            <input type="number" step="0.01" name="food_cost" class="form-control" value="0" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Extra Charges ($)</label>
                            <input type="number" step="0.01" name="extra_charges" class="form-control" value="0" required>
                        </div>
                        <div class="form-group">
                            <label>GST (%)</label>
                            <input type="number" step="0.01" name="gst_percent" class="form-control" value="18" required>
                        </div>
                    </div>
                    <button type="submit" name="generate_bill" class="btn btn-primary" style="width: 100%;">Generate Invoice</button>
                </form>
            </div>

            <!-- Recent Bills -->
            <div class="glass-container" style="overflow-y: auto; max-height: 500px;">
                <h3 style="margin-bottom: 1.5rem; color: var(--secondary-color);">Recent Invoices</h3>
                <?php
                if(isset($_GET['success'])) {
                    echo '<div style="color: #2ecc71; margin-bottom: 1rem;">Bill generated successfully.</div>';
                }
                
                $sql = "SELECT b.id as bill_id, b.total_amount, b.date_generated, rb.name 
                        FROM billing b 
                        JOIN room_booking rb ON b.booking_id = rb.id 
                        ORDER BY b.id DESC LIMIT 5";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<div style='background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid rgba(255,255,255,0.1);'>";
                        echo "<div style='display: flex; justify-content: space-between; align-items: center;'>";
                        echo "<div><strong style='color:var(--text-light);'>Invoice #".$row['bill_id']."</strong><br><span style='font-size:0.8rem;color:rgba(255,255,255,0.6);'>".$row['name']."</span></div>";
                        echo "<div style='text-align: right;'><strong style='color:var(--secondary-color);'>$".$row['total_amount']."</strong><br><a href='payment.php?bill_id=".$row['bill_id']."&amount=".$row['total_amount']."' class='btn btn-outline' style='padding: 0.2rem 0.5rem; font-size: 0.7rem; margin-top: 0.5rem;'>Process Payment</a></div>";
                        echo "</div></div>";
                    }
                } else {
                    echo "<p style='color: rgba(255,255,255,0.5);'>No recent invoices found.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>

</body>
</html>

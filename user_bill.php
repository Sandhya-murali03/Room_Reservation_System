<?php
session_start();
if(!isset($_SESSION['user_logged_in'])) {
    header("Location: loginpage.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$booking_id = isset($_GET['id']) ? $_GET['id'] : '';

// Fetch bill details
$stmt = $conn->prepare("SELECT b.*, rb.name, rb.room_type, rb.days FROM billing b JOIN room_booking rb ON b.booking_id = rb.id WHERE b.booking_id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $bill = $result->fetch_assoc();
} else {
    die("Bill not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Your Invoice</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .invoice-card { max-width: 600px; margin: 4rem auto; }
        .invoice-details { margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem; }
        .invoice-row { display: flex; justify-content: space-between; margin-bottom: 0.8rem; }
        .invoice-total { font-size: 1.5rem; color: var(--secondary-color); font-weight: bold; margin-top: 1rem; border-top: 2px solid var(--secondary-color); padding-top: 1rem; }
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
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <div class="glass-container invoice-card">
            <h2 style="text-align: center; color: var(--text-light); margin-bottom: 0.5rem;">Booking Confirmation</h2>
            <p style="text-align: center; color: #2ecc71;">Your room is secured!</p>

            <div class="invoice-details">
                <h3 style="margin-bottom: 1rem;">Invoice Summary</h3>
                <div class="invoice-row">
                    <span>Guest Name:</span>
                    <span><?php echo $bill['name']; ?></span>
                </div>
                <div class="invoice-row">
                    <span>Room Type (<?php echo $bill['days']; ?> Nights):</span>
                    <span><?php echo $bill['room_type']; ?></span>
                </div>
                <div class="invoice-row">
                    <span>Room Cost:</span>
                    <span>$<?php echo number_format($bill['room_cost'], 2); ?></span>
                </div>
                <div class="invoice-row">
                    <span>GST (18%):</span>
                    <span>$<?php echo number_format($bill['gst'], 2); ?></span>
                </div>
                <div class="invoice-row invoice-total">
                    <span>Total Amount:</span>
                    <span>$<?php echo number_format($bill['total_amount'], 2); ?></span>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="user_payment.php?bill_id=<?php echo $bill['id']; ?>&amount=<?php echo $bill['total_amount']; ?>" class="btn btn-primary" style="width: 100%;">Proceed to Payment</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>

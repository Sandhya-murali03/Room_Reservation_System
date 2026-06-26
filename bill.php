<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['generate_bill'])) {
    $booking_id = $_POST['booking_id'];
    $room_cost = $_POST['room_cost'];
    $food_cost = $_POST['food_cost'];
    $extra_charges = $_POST['extra_charges'];
    $gst_percent = $_POST['gst_percent'];

    $subtotal = $room_cost + $food_cost + $extra_charges;
    $gst_amount = ($subtotal * $gst_percent) / 100;
    $total_amount = $subtotal + $gst_amount;

    $stmt = $conn->prepare("INSERT INTO billing (booking_id, room_cost, food_cost, extra_charges, gst, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iddddd", $booking_id, $room_cost, $food_cost, $extra_charges, $gst_amount, $total_amount);
    
    if($stmt->execute()) {
        header("Location: billing.php?success=1");
    } else {
        header("Location: billing.php?error=1");
    }
    
    $stmt->close();
    $conn->close();
}
?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['book'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $aadhaar = $_POST['aadhaar'];
    $pan = $_POST['pan'];
    $room_type = $_POST['room_type'];
    $staff_id = !empty($_POST['staff_id']) ? $_POST['staff_id'] : NULL;
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $days = $_POST['days'];

    $stmt = $conn->prepare("INSERT INTO room_booking (name, age, aadhaar, pan, room_type, staff_id, check_in, check_out, days) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssissi", $name, $age, $aadhaar, $pan, $room_type, $staff_id, $check_in, $check_out, $days);
    
    if($stmt->execute()) {
        $booking_id = $conn->insert_id;
        
        // Auto-calculate base bill
        $rate = 50; // Default
        if(strpos($room_type, 'AC') !== false) $rate = 80;
        if(strpos($room_type, 'Deluxe') !== false) $rate = 120;
        if(strpos($room_type, 'Suite') !== false) $rate = 250;
        
        $room_cost = $rate * $days;
        $gst = $room_cost * 0.18;
        $total = $room_cost + $gst;
        
        $bill_stmt = $conn->prepare("INSERT INTO billing (booking_id, room_cost, food_cost, extra_charges, gst, total_amount) VALUES (?, ?, 0, 0, ?, ?)");
        $bill_stmt->bind_param("iddd", $booking_id, $room_cost, $gst, $total);
        $bill_stmt->execute();
        
        header("Location: user_bill.php?id=" . $booking_id);
    } else {
        header("Location: roombook.php?error=1");
    }
    
    $stmt->close();
    $conn->close();
}
?>

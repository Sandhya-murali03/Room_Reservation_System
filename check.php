<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['checkout'])) {
    $booking_id = $_POST['booking_id'];

    $stmt = $conn->prepare("UPDATE room_booking SET status = 'Checked Out' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if($stmt->execute()) {
        header("Location: checking.php?success=1");
    } else {
        header("Location: checking.php?error=1");
    }
    
    $stmt->close();
    $conn->close();
}
?>

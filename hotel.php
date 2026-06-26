<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['add_staff'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $shift = $_POST['shift'];
    $salary = $_POST['salary'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("INSERT INTO hotel_staff (name, role, shift, salary, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $name, $role, $shift, $salary, $contact);
    
    if($stmt->execute()) {
        header("Location: hotelstaff.php?success=1");
    } else {
        header("Location: hotelstaff.php?error=1");
    }
    
    $stmt->close();
    $conn->close();
}
?>

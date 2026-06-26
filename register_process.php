<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        header("Location: register.php?error=1");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO login (name, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $name, $email, $pass);
    
    if($stmt->execute()) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_name'] = $name;
        header("Location: home.php");
    } else {
        header("Location: register.php?error=1");
    }
    
    $stmt->close();
    $conn->close();
}
?>

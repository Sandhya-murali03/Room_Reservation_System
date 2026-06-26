<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM login WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if($user['role'] == 'admin') {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $user['name'];
            header("Location: hotelstaff.php");
        } else {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_name'] = $user['name'];
            header("Location: home.php");
        }
        exit();
    } else {
        header("Location: loginpage.php?error=1");
        exit();
    }
}
?>

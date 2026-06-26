<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: loginpage.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "luxury_hotel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$bill_id = isset($_GET['bill_id']) ? $_GET['bill_id'] : '';
$amount = isset($_GET['amount']) ? $_GET['amount'] : '';

if(isset($_POST['process_payment'])) {
    $p_bill_id = $_POST['bill_id'];
    $p_amount = $_POST['amount'];
    $method = $_POST['method'];

    $stmt = $conn->prepare("INSERT INTO payment (bill_id, amount, method) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $p_bill_id, $p_amount, $method);
    
    if($stmt->execute()) {
        $success_msg = "Payment of $".$p_amount." via ".$method." was successful!";
    } else {
        $error_msg = "Payment processing failed.";
    }
    
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luxe Hotel | Payment Processing</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .payment-card {
            max-width: 500px;
            margin: 4rem auto;
            text-align: center;
        }
        .payment-methods {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .method-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            width: 100px;
        }
        .method-btn:hover {
            border-color: var(--secondary-color);
            background: rgba(212, 175, 55, 0.1);
        }
        .method-btn.selected {
            border-color: var(--secondary-color);
            background: rgba(212, 175, 55, 0.2);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }
        .success-animation {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #2ecc71;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 1.5rem;
            animation: zoomInOut 1s ease-in-out;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">GRAND LUXE <span style="font-size: 0.8rem; color: var(--text-light); font-family: var(--font-body);">ADMIN</span></div>
        <ul class="nav-links">
            <li><a href="hotelstaff.php">Staff</a></li>
            <li><a href="checking.php">Bookings</a></li>
            <li><a href="billing.php">Billing</a></li>
            <li><a href="logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem;">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <div class="glass-container payment-card">
            <?php if(isset($success_msg)): ?>
                <div class="success-animation">✓</div>
                <h2 style="color: #2ecc71; margin-bottom: 1rem;">Payment Successful</h2>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 2rem;"><?php echo $success_msg; ?></p>
                <a href="billing.php" class="btn btn-outline">Return to Billing</a>
            <?php else: ?>
                <h2 style="color: var(--text-light); margin-bottom: 0.5rem;">Secure Payment</h2>
                <p style="color: rgba(255,255,255,0.6); margin-bottom: 2rem;">Invoice #<?php echo htmlspecialchars($bill_id); ?></p>
                
                <h1 style="color: var(--secondary-color); font-size: 3rem; font-family: var(--font-heading); margin-bottom: 2rem;">
                    $<?php echo htmlspecialchars($amount); ?>
                </h1>

                <?php if(isset($error_msg)) echo '<p style="color: #e74c3c;">'.$error_msg.'</p>'; ?>

                <form action="" method="POST" id="paymentForm">
                    <input type="hidden" name="bill_id" value="<?php echo htmlspecialchars($bill_id); ?>">
                    <input type="hidden" name="amount" value="<?php echo htmlspecialchars($amount); ?>">
                    <input type="hidden" name="method" id="selectedMethod" value="Card">
                    
                    <p style="text-align: left; margin-bottom: 1rem; color: rgba(255,255,255,0.8);">Select Payment Method:</p>
                    <div class="payment-methods">
                        <div class="method-btn selected" onclick="selectMethod(this, 'Card')">Card</div>
                        <div class="method-btn" onclick="selectMethod(this, 'Google Pay')">GPay</div>
                        <div class="method-btn" onclick="selectMethod(this, 'PhonePe')">PhonePe</div>
                        <div class="method-btn" onclick="selectMethod(this, 'Cash')">Cash</div>
                    </div>

                    <button type="submit" name="process_payment" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Confirm Payment</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function selectMethod(element, method) {
            document.querySelectorAll('.method-btn').forEach(btn => btn.classList.remove('selected'));
            element.classList.add('selected');
            document.getElementById('selectedMethod').value = method;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>

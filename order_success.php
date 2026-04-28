<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Order Successfully Placed!</h2>
        <p>Your order ID is: <?php echo intval($_GET['order_id']); ?></p>
        <a href="student_dashboard.php" class="button">Return to Dashboard</a>
    </div>
</div>

</body>
</html>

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
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Campus Catering & Student Ordering System</h1>
    <p>Texas Wesleyan University</p>
</header>

<nav>
    <a href="student_dashboard.php" class="active">Dashboard</a>
    <a href="vendors.php">Browse Vendors</a>
    <a href="order_history.php">Order History</a>
    <a href="cart.php">Cart <span class="cart-badge">2</span></a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Account Balance</h2>

<?php
include("db_connect.php");

$student_id = $_SESSION['student_id'];
$query = "SELECT balance FROM student WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$balance = 0.00;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $balance = $row['balance'];
}
?>

<h3>$<?php echo number_format($balance, 2); ?></h3>

    </div>

<div class="card">
    <h2>Recent Orders</h2>

<?php
$stmt = $conn->prepare("
    SELECT o.order_id, o.total_cost, o.status, o.order_date, v.vendor_name
    FROM orders o
    JOIN vendor v ON o.vendor_id = v.vendor_id
    WHERE o.student_id = ?
    ORDER BY o.order_date DESC
    LIMIT 5
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($order = $result->fetch_assoc()) {
        echo "<p>
            <strong>#{$order['order_id']}</strong> – 
            {$order['vendor_name']} – 
            $" . number_format($order['total_cost'],2) . " – 
            {$order['status']}
        </p>";
    }
} else {
    echo "<p>No recent orders.</p>";
}
?>
</div>
<footer>
    <p>© 2026 Texas Wesleyan University</p>
    <p>CSC 4341 – Database Systems Project</p>
</footer>

</body>
</html>

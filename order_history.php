<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include("db_connect.php");

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("
    SELECT o.order_id, o.total_cost, o.status, o.order_date, v.vendor_name
    FROM orders o
    JOIN vendor v ON o.vendor_id = v.vendor_id
    WHERE o.student_id = ?
    ORDER BY o.order_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Order History</h1>
</header>

<nav>
    <a href="student_dashboard.php">Dashboard</a>
    <a href="vendors.php">Browse Vendors</a>
    <a href="order_history.php" class="active">Order History</a>
    <a href="cart.php">Cart</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

<?php
if ($result->num_rows > 0) {

    echo '<table>
            <tr>
                <th>Order ID</th>
                <th>Vendor</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>';

    while ($order = $result->fetch_assoc()) {

        echo '<tr>
                <td>#' . $order['order_id'] . '</td>
                <td>' . htmlspecialchars($order['vendor_name']) . '</td>
                <td>$' . number_format($order['total_cost'],2) . '</td>
                <td>' . htmlspecialchars($order['status']) . '</td>
                <td>' . $order['order_date'] . '</td>
              </tr>';
    }

    echo '</table>';

} else {
    echo '<div class="card"><p>No orders found.</p></div>';
}
?>

</div>

</body>
</html>


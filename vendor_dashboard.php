 <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit();
}

include("db_connect.php");

$vendor_id = $_SESSION['vendor_id'];
$vendor_name = $_SESSION['vendor_name'];

/* Handle Status Update */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {

    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ? AND vendor_id = ?");
    $stmt->bind_param("sii", $new_status, $order_id, $vendor_id);
    $stmt->execute();
}

/* Fetch Orders For This Vendor */
$stmt = $conn->prepare("
    SELECT o.order_id, o.total_cost, o.status, o.order_date,
           s.f_name, s.l_name
    FROM orders o
    JOIN student s ON o.student_id = s.student_id
    WHERE o.vendor_id = ?
    ORDER BY o.order_date DESC
");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();

$stmt->bind_result($order_id, $total_cost, $status, $order_date, $f_name, $l_name);

$orders = [];

while ($stmt->fetch()) {
    $orders[] = [
        'order_id' => $order_id,
        'total_cost' => $total_cost,
        'status' => $status,
        'order_date' => $order_date,
        'f_name' => $f_name,
        'l_name' => $l_name
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vendor Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1><?php echo htmlspecialchars($vendor_name); ?> Dashboard</h1>
</header>

<nav>
    <a href="vendor_dashboard.php" class="active">Orders</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

<?php
if (!empty($orders)) {

    echo '<table>
            <tr>
                <th>Order ID</th>
                <th>Student</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update</th>
            </tr>';
}

foreach ($orders as $order) {

    echo '<tr>';
    echo '<td>#' . $order['order_id'] . '</td>';
    echo '<td>' . htmlspecialchars($order['f_name']) . ' ' . htmlspecialchars($order['l_name']) . '</td>';
    echo '<td>$' . number_format($order['total_cost'], 2) . '</td>';
    echo '<td>' . htmlspecialchars($order['status']) . '</td>';
    echo '<td>' . $order['order_date'] . '</td>';
    echo '<td>';

    echo '<form method="POST">';
    echo '<input type="hidden" name="order_id" value="' . $order['order_id'] . '">';

    echo '<select name="status">';

    $statuses = ['Placed', 'Preparing', 'Ready', 'Completed'];

    foreach ($statuses as $status_option) {
        $selected = ($order['status'] == $status_option) ? 'selected' : '';
        echo "<option value=\"$status_option\" $selected>$status_option</option>";
    }

    echo '</select>';
    echo '<input type="submit" value="Update" class="button">';
    echo '</form>';

    echo '</td>';
    echo '</tr>';
}
?>

</div>

</body>
</html>

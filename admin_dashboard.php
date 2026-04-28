<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include("db_connect.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
</header>

<nav>
    <a href="admin_dashboard.php" class="active">Reports</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

<?php
/* 1️⃣ Total Orders */
$result = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$row = $result->fetch_assoc();
echo "<div class='card'><h2>Total Orders</h2><h3>{$row['total_orders']}</h3></div>";

/* 2️⃣ Total Revenue */
$result = $conn->query("SELECT SUM(total_cost) AS total_revenue FROM orders");
$row = $result->fetch_assoc();
$total_revenue = $row['total_revenue'] ?? 0;
echo "<div class='card'><h2>Total Revenue</h2><h3>$" . number_format($total_revenue,2) . "</h3></div>";

/* 3️⃣ Revenue Per Vendor */
echo "<div class='card'><h2>Revenue Per Vendor</h2>";

$result = $conn->query("
    SELECT v.vendor_name, SUM(o.total_cost) AS revenue
    FROM orders o
    JOIN vendor v ON o.vendor_id = v.vendor_id
    GROUP BY v.vendor_name
");

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Vendor</th>
                <th>Revenue</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['vendor_name']}</td>
                <td>$" . number_format($row['revenue'],2) . "</td>
              </tr>";
    }
    echo "</table>";
}
echo "</div>";

/* 4️⃣ Orders Per Vendor */
echo "<div class='card'><h2>Orders Per Vendor</h2>";

$result = $conn->query("
    SELECT v.vendor_name, COUNT(o.order_id) AS order_count
    FROM orders o
    JOIN vendor v ON o.vendor_id = v.vendor_id
    GROUP BY v.vendor_name
");

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Vendor</th>
                <th>Orders</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['vendor_name']}</td>
                <td>{$row['order_count']}</td>
              </tr>";
    }
    echo "</table>";
}
echo "</div>";

/* 5️⃣ Top Selling Items */
echo "<div class='card'><h2>Top Selling Items</h2>";

$result = $conn->query("
    SELECT m.item_name, SUM(od.quantity) AS total_sold
    FROM order_detail od
    JOIN menu_item m ON od.item_id = m.item_id
    GROUP BY m.item_name
    ORDER BY total_sold DESC
    LIMIT 5
");

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Item</th>
                <th>Total Sold</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['item_name']}</td>
                <td>{$row['total_sold']}</td>
              </tr>";
    }
    echo "</table>";
}
echo "</div>";
?>

</div>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include("db_connect.php");

if (!isset($_GET['vendor_id'])) {
    header("Location: vendors.php");
    exit();
}

$vendor_id = intval($_GET['vendor_id']);

/* Get Vendor Info */
$stmt = $conn->prepare("SELECT vendor_name FROM vendor WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$vendor_result = $stmt->get_result();

if ($vendor_result->num_rows == 0) {
    header("Location: vendors.php");
    exit();
}

$vendor = $vendor_result->fetch_assoc();

/* Get Menu Items */
$stmt = $conn->prepare("SELECT * FROM menu_item WHERE vendor_id = ? AND is_available = 1");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$menu_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1><?php echo htmlspecialchars($vendor['vendor_name']); ?> Menu</h1>
</header>

<nav>
    <a href="student_dashboard.php">Dashboard</a>
    <a href="vendors.php" class="active">Browse Vendors</a>
    <a href="order_history.php">Order History</a>
    <a href="cart.php">Cart</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

<?php
if ($menu_result->num_rows > 0) {
    while ($item = $menu_result->fetch_assoc()) {
        echo '
        <div class="card">
            <h3>' . htmlspecialchars($item["item_name"]) . '</h3>
            <p>' . htmlspecialchars($item["description"]) . '</p>
            <p><strong>$' . number_format($item["price"],2) . '</strong></p>
            <form action="cart.php" method="POST">
                <input type="hidden" name="item_id" value="' . $item["item_id"] . '">
                <label>Quantity:</label><br>
                <input type="number" name="quantity" min="1" value="1" required><br><br>
                <input type="submit" value="Add to Cart" class="button">
            </form>
        </div>
        ';
    }
} else {
    echo '<div class="card"><p>No items available.</p></div>';
}
?>

</div>

</body>
</html>

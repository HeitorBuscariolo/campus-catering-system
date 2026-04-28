<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include("db_connect.php");

/* Initialize cart if not exists */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Handle Add to Cart */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_id = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity > 0) {

        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id] += $quantity;
        } else {
            $_SESSION['cart'][$item_id] = $quantity;
        }
    }
}

/* Handle Remove */
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
}

/* Calculate total */
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Your Cart</h1>
</header>

<nav>
    <a href="student_dashboard.php">Dashboard</a>
    <a href="vendors.php">Browse Vendors</a>
    <a href="order_history.php">Order History</a>
    <a href="cart.php" class="active">Cart</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

<?php
if (!empty($_SESSION['cart'])) {

    echo '<table>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Action</th>
            </tr>';

    foreach ($_SESSION['cart'] as $item_id => $quantity) {

        $stmt = $conn->prepare("SELECT item_name, price FROM menu_item WHERE item_id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $item = $result->fetch_assoc();

        $line_total = $item['price'] * $quantity;
        $total += $line_total;

        echo '<tr>
                <td>' . htmlspecialchars($item['item_name']) . '</td>
                <td>' . $quantity . '</td>
                <td>$' . number_format($line_total,2) . '</td>
                <td><a href="cart.php?remove=' . $item_id . '" class="button">Remove</a></td>
              </tr>';
    }

    echo '</table>';

    echo '<h3>Total: $' . number_format($total,2) . '</h3>';

    echo '<br><a href="confirm_order.php" class="button">Confirm Order</a>';

} else {
    echo '<div class="card"><p>Your cart is empty.</p></div>';
}
?>

</div>

</body>
</html>

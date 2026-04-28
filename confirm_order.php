<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include("db_connect.php");

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$total = 0;
$vendor_groups = [];

/* Step 1: Group cart items by vendor */
foreach ($_SESSION['cart'] as $item_id => $quantity) {

    $stmt = $conn->prepare("SELECT price, vendor_id FROM menu_item WHERE item_id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();

    $line_total = $item['price'] * $quantity;
    $total += $line_total;

    $vendor_id = $item['vendor_id'];

    if (!isset($vendor_groups[$vendor_id])) {
        $vendor_groups[$vendor_id] = [];
    }

    $vendor_groups[$vendor_id][] = [
        'item_id' => $item_id,
        'quantity' => $quantity,
        'price' => $item['price']
    ];
}

/* Step 2: Check balance */
$stmt = $conn->prepare("SELECT balance FROM student WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['balance'] < $total) {
    echo "Insufficient balance.";
    exit();
}

/* Step 3: Begin transaction */
$conn->begin_transaction();

try {

    foreach ($vendor_groups as $vendor_id => $items) {

        $vendor_total = 0;

        foreach ($items as $item) {
            $vendor_total += $item['price'] * $item['quantity'];
        }

        /* Insert order per vendor */
        $stmt = $conn->prepare("
            INSERT INTO orders (student_id, vendor_id, status, total_cost)
            VALUES (?, ?, 'Placed', ?)
        ");
        $stmt->bind_param("iid", $student_id, $vendor_id, $vendor_total);
        $stmt->execute();

        $order_id = $conn->insert_id;

        /* Insert order details */
        foreach ($items as $item) {

            $line_total = $item['price'] * $item['quantity'];

            $stmt = $conn->prepare("
                INSERT INTO order_detail (order_id, item_id, quantity, line_total)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("iiid", $order_id, $item['item_id'], $item['quantity'], $line_total);
            $stmt->execute();
        }

        /* Insert transaction record per order */
        $stmt = $conn->prepare("
            INSERT INTO transactions (transaction_type, student_id, order_id, amount)
            VALUES ('Debit', ?, ?, ?)
        ");
        $stmt->bind_param("iid", $student_id, $order_id, $vendor_total);
        $stmt->execute();
    }

    /* Deduct total balance once */
    $stmt = $conn->prepare("
        UPDATE student SET balance = balance - ?
        WHERE student_id = ?
    ");
    $stmt->bind_param("di", $total, $student_id);
    $stmt->execute();

    $conn->commit();

    $_SESSION['cart'] = [];

    header("Location: order_success.php");
    exit();

} catch (Exception $e) {

    $conn->rollback();
    echo "Order failed.";
}
?>

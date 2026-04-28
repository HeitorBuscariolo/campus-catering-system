<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include("db_connect.php");

$sql = "SELECT * FROM vendor";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Vendors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Campus Catering & Student Ordering System</h1>
    <p>Texas Wesleyan University</p>
</header>

<nav>
    <a href="student_dashboard.php">Dashboard</a>
    <a href="vendors.php" class="active">Browse Vendors</a>
    <a href="order_history.php">Order History</a>
    <a href="cart.php">Cart</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Select a Vendor</h2>
    </div>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '
        <div class="card">
            <h3>' . htmlspecialchars($row["vendor_name"]) . '</h3>
            <p>Location: ' . htmlspecialchars($row["location"]) . '</p>
            <a href="menu.php?vendor_id=' . $row["vendor_id"] . '" class="button">View Menu</a>
        </div>
        ';
    }
} else {
    echo '<div class="card"><p>No vendors available.</p></div>';
}
?>

</div>

<footer>
    <p>© 2026 Texas Wesleyan University</p>
</footer>

</body>
</html>

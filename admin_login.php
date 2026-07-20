<?php
session_start();
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {

$admin = $result->fetch_assoc();

if (password_verify($password, $admin['password'])) {

$_SESSION['admin_id'] = $admin['admin_id'];

header("Location: admin_dashboard.php");
exit();
} else {
$error = "Invalid email or password.";
}
} else {
$error = "Invalid email or password.";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">
<h2>Admin Login</h2>

<?php if (isset($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>

<form method="POST">
<input type="text" name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<input type="submit" value="Login" class="button">
</form>
</div>
</div>

</body>
</html>

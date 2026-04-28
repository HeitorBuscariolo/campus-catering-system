<?php
session_start();
include("db_connect.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password (secure)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT student_id FROM student WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Email already registered.";
    } else {

        $balance = 175.00;

        $stmt = $conn->prepare("
            INSERT INTO student (f_name, l_name, email, balance, password)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("sssds", $f_name, $l_name, $email, $balance, $hashed_password);

        if ($stmt->execute()) {
            $message = "Registration successful. You can now login.";
        } else {
            $message = "Error creating account.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Campus Catering & Student Ordering System</h1>
    <p>Texas Wesleyan University</p>
</header>

<div class="container">
    <div class="card">
        <h2>Create Student Account</h2>

        <?php if (!empty($message)) echo "<p>$message</p>"; ?>

        <form method="POST">
            <input type="text" name="f_name" placeholder="First Name" required><br><br>
            <input type="text" name="l_name" placeholder="Last Name" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <input type="submit" value="Register" class="button">
        </form>

        <br>
        <a href="student_login.php">Back to Login</a>
    </div>
</div>

</body>
</html>

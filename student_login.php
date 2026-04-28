<?php
session_start();
include("db_connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

$sql = "SELECT * FROM student WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['student_name'] = $row['f_name'];

        header("Location: student_dashboard.php");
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
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Campus Catering & Student Ordering System</h1>
    <p>Texas Wesleyan University</p>
</header>

<div class="container">
    <div class="card">
        <h2>Student Login</h2>

        <form method="POST">
            <label>Email:</label><br>
            <input type="text" name="email" required><br><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>

            <input type="submit" value="Login" class="button">
        </form>
<br>
<p>Don't have an account? <a href="student_register.php">Register here</a></p>

        <p style="color:red;"><?php echo $error; ?></p>
    </div>
</div>

</body>
</html>

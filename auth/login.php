<?php
session_start();
include("../config/db.php");

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            header("Location: home.php");
            exit();
        } else {
            echo "Incorrect Password";
        }
    } else {
        echo "Invalid Email";
    }
}
?>

<!DOCTYPE html>
<html>
<header class="site-header">
    <h1 class="site-title">Trails & Tides</h1>
    <p class="tagline">Plan • Travel • Explore</p>
</header>

<head>
    <title>Login | Trails & Tides</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <div class="auth-container">
        <h2>Login</h2>

        <form method="POST">
            ENTER EMAIL<input type="email" name="email" placeholder="Email" required>
            ENTER PASSWORD<input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>

        <div class="auth-links">
            <a href="register.php">Create account</a>
        </div>
    </div>

</body>

</html>
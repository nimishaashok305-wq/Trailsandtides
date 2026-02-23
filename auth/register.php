<?php
include("../config/db.php");

echo "Connected DB: " . $database . "<br>";
?>
<?php
session_start();
include("../config/db.php");

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid Email Address!";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters!";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $message = "Email already exists!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (name, email, password, role) 
VALUES ('$name', '$email', '$hashed', 'user')";

            $result = mysqli_query($conn, $query);

            if (!$result) {
                die("Insert Failed: " . mysqli_error($conn));
            } else {
                echo "Inserted Successfully!";
                echo "<br>Last Insert ID: " . mysqli_insert_id($conn);
            }
        }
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
    <title>Register | Trails & Tides</title>
    <link rel="stylesheet" href="../assets/css/style.css">


</head>

<body>


    <div class="form-card">
        <h2>Create Account</h2>

        <form method="POST" action="">
            NAME<input type="text" placeholder="Full Name" required>
            EMAIL<input type="email" placeholder="Email" required>
            PASSWORD<input type="password" placeholder="Password" required>

            <button type="submit">Register</button>
        </form>
    </div>


    <a href="login.php">Already have an account?</a>
</body>

</html>
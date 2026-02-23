<!DOCTYPE html>
<html lang="en">
<header class="site-header">
    <h1 class="site-title">Trails & Tides</h1>
    <p class="tagline">Plan • Travel • Explore</p>
</header>

<head>
    <meta charset="UTF-8">
    <title>Book Your Trip</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h2 style="text-align:center;">Trip Booking 🧳</h2>

    <div class="booking-container">
        <form class="booking-form">

            <label>Destination</label>
            <select>
                <option>Goa</option>
                <option>Manali</option>
                <option>Jaipur</option>
            </select>

            <label>Start Date</label>
            <input type="date">

            <label>End Date</label>
            <input type="date">

            <label>No. of Travelers</label>
            <input type="number" min="1" value="1">

            <label>Estimated Budget (₹)</label>
            <input type="number" placeholder="Enter budget">

            <button type="submit">Confirm Booking</button>

        </form>
    </div>

</body>

</html>
<?php
session_start();
include("../config/db.php");

$tour_id = $_GET['tour_id'];

if (isset($_POST['book'])) {

    $user_id = $_SESSION['user_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $travelers = $_POST['travelers'];
    $total_cost = $_POST['total_cost'];

    mysqli_query($conn, "INSERT INTO bookings 
    (user_id, tour_id, start_date, end_date, travelers, total_cost)
    VALUES ('$user_id','$tour_id','$start_date','$end_date','$travelers','$total_cost')");

    echo "Booking Successful!";
}
?>
<?php
session_start();
include("config.php");

$tour_id = $_GET['tour_id'];

if (isset($_POST['book'])) {

    $user_id = $_SESSION['user_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $travelers = $_POST['travelers'];
    $total_cost = $_POST['total_cost'];

    mysqli_query($conn, "INSERT INTO bookings 
    (user_id, tour_id, start_date, end_date, travelers, total_cost)
    VALUES ('$user_id','$tour_id','$start_date','$end_date','$travelers','$total_cost')");

    echo "<h3>Booking Successful!</h3>";
}
?>

<h2>Book Your Tour</h2>

<form method="POST">
    Start Date: <input type="date" name="start_date" required><br><br>
    End Date: <input type="date" name="end_date" required><br><br>
    Travelers: <input type="number" name="travelers" required><br><br>
    Estimated Total Cost: <input type="number" name="total_cost" required><br><br>
    <button type="submit" name="book">Confirm Booking</button>
</form>
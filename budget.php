<!DOCTYPE html>
<html>
<header class="site-header">
    <h1 class="site-title">Trails & Tides</h1>
    <p class="tagline">Plan • Travel • Explore</p>
</header>

<div class="budget-total">
    Estimated Total: ₹12,000
</div>

<head>
    <title>Budget Planner | Trails & Tides</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>


<body>

    <div class="budget-wrapper">

        <h2>Budget Planner 💰</h2>
        <p class="budget-subtext">Plan your trip expenses and stay on track.</p>

        <form class="budget-form">

            <div class="form-group">
                <label>Destination</label>
                <input type="text" placeholder="e.g. Manali">
            </div>

            <div class="form-group">
                <label>Number of Days</label>
                <input type="number" min="1" value="3">
            </div>

            <div class="form-group">
                <label>Accommodation (per day)</label>
                <input type="number" placeholder="₹">
            </div>

            <div class="form-group">
                <label>Food (per day)</label>
                <input type="number" placeholder="₹">
            </div>

            <div class="form-group">
                <label>Transport</label>
                <input type="number" placeholder="₹">
            </div>

            <div class="form-group">
                <label>Miscellaneous</label>
                <input type="number" placeholder="₹">
            </div>
            <div class="budget-total">
                Estimated Total: ₹12,000
            </div>

            <button type="submit" class="budget-btn">
                Calculate Budget
            </button>

        </form>

    </div>

</body>

</html>
<?php
session_start();
include("../config/db.php");

if (isset($_POST['save'])) {

    $user_id = $_SESSION['user_id'];
    $tour_id = $_POST['tour_id'];
    $transport = $_POST['transport'];
    $stay = $_POST['stay'];
    $food = $_POST['food'];
    $other = $_POST['other'];

    $total = $transport + $stay + $food + $other;

    mysqli_query($conn, "INSERT INTO budgets 
    (user_id, tour_id, transport_cost, stay_cost, food_cost, other_cost, total_budget)
    VALUES ('$user_id','$tour_id','$transport','$stay','$food','$other','$total')");

    echo "<h3>Budget Saved! Total = ₹$total</h3>";
}
?>

<h2>Budget Planner</h2>

<form method="POST">
    Tour ID: <input type="number" name="tour_id" required><br><br>
    Transport: <input type="number" name="transport" required><br><br>
    Stay: <input type="number" name="stay" required><br><br>
    Food: <input type="number" name="food" required><br><br>
    Other: <input type="number" name="other" required><br><br>
    <button type="submit" name="save">Save Budget</button>
</form>
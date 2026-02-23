<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html>
<header class="site-header">
    <h1 class="site-title">Trails & Tides</h1>
    <p class="tagline">Plan • Travel • Explore</p>
</header>

<head>
    <title>Tours | Trails & Tides</title>
</head>

<body>

    <h2 style="text-align:center;">Available Tours</h2>

    <p style="text-align:center;">
        Tours for selected destination will appear here.
    </p>

</body>

</html>
<?php
session_start();
include("../config/db.php");

$destination_id = $_GET['destination_id'];

$tours = mysqli_query($conn, "SELECT * FROM tours WHERE destination_id='$destination_id'");
?>

<h2>Available Tours</h2>

<?php while ($tour = mysqli_fetch_assoc($tours)) { ?>
    <div style="border:1px solid #aaa; padding:15px; margin:15px;">
        <h3><?php echo $tour['title']; ?></h3>
        <p>Duration: <?php echo $tour['duration']; ?></p>
        <p>Price: ₹<?php echo $tour['price']; ?></p>
        <p>Includes: <?php echo $tour['includes']; ?></p>

        <a href="booking.php?tour_id=<?php echo $tour['id']; ?>">
            Book Now
        </a>
    </div>
<?php } ?>
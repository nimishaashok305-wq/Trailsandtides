<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
SELECT bookings.*, tours.title 
FROM bookings
JOIN tours ON bookings.tour_id = tours.id
WHERE bookings.user_id = '$user_id'
");
?>

<h2>My Bookings</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div style="border:1px solid #ddd; padding:10px; margin:10px;">
        <h3><?php echo $row['title']; ?></h3>
        <p>From: <?php echo $row['start_date']; ?></p>
        <p>To: <?php echo $row['end_date']; ?></p>
        <p>Travelers: <?php echo $row['travelers']; ?></p>
        <p>Total Cost: ₹<?php echo $row['total_cost']; ?></p>
    </div>
<?php } ?>
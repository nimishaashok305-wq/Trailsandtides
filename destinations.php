<?php
// Database connection
include("config/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<header class="site-header">
    <h1 class="site-title">Trails & Tides</h1>
    <p class="tagline">Plan • Travel • Explore</p>
</header>

<head>
    <meta charset="UTF-8">
    <title>Destinations | Trails & Tides</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h2 style="text-align:center;">Explore Destinations 🌍</h2>

    <div class="features">

        <?php
        $sql = "SELECT * FROM destinations";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                $id = $row['destination_id'];
                $name = $row['name'];
                $description = $row['description'];
                $image = $row['image'];
        ?>
                <a href="tours.php?id=<?php echo $id; ?>" class="destinations-card">

                    <img src="assets/images/<?php echo $image; ?>" alt="<?php echo $name; ?>">

                    <div class="card-content">
                        <h3><?php echo $name; ?></h3>
                        <p><?php echo $description; ?></p>
                    </div>

                </a>

        <?php
            }
        } else {
            echo "<p style='text-align:center;'>No destinations found.</p>";
        }
        ?>

    </div>

</body>

</html>
<?php
session_start();
include("../config/db.php");

$result = mysqli_query($conn, "SELECT * FROM destinations");
?>

<h2>Explore Destinations</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div style="border:1px solid #ccc; padding:15px; margin:15px;">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>

        <a href="tours.php?destination_id=<?php echo $row['id']; ?>">
            View Tours
        </a>

        <br><br>

        <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" target="_blank">
            View on Map
        </a>
    </div>
<?php } ?>
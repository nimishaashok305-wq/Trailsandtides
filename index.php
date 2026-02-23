<!DOCTYPE html>
<html lang="en">

<header class="site-header">
    <h1 class="site-title">Trails & Tides</h1>
    <p class="tagline">Plan • Travel • Explore</p>
</header>


<head>
    <meta charset="UTF-8">
    <title>Trails & Tides</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>



    <header>
        <nav class="navbar">



            <div class="nav-links">
                <a href="destinations.php">Destinations</a>
                <a href="booking.php">Bookings</a>
                <a href="budget.php">Budget Planner</a>
            </div>

            <div class="auth-area">

                <a href="auth/login.php" class="btn-outline">Login</a>
                <a href="auth/register.php" class="btn-filled">Register</a>


                <div class="profile-menu">
                    <div class="profile-circle">N</div>

                    <div class="profile-dropdown">
                        <a href="#">Edit Profile</a>
                        <a href="booking.php">My Bookings</a>
                        <a href="budget.php">Budget Planner</a>
                        <a href="auth/logout.php">Logout</a>
                    </div>
                </div>

            </div>

            <div class="doodle-bg"></div>
            <div class="profile-menu">
                <span class="profile-name">My Profile ⌄</span>

                <div class="dropdown">
                    <a href="#">Edit Profile</a>
                    <a href="#">Settings</a>
                    <a href="auth/logout.php">Logout</a>
                </div>
            </div>

        </nav>
    </header>


    <section class="hero">
        <h1>Plan Your Journey ✈️</h1>
        <p>Explore destinations, manage budgets, and book with ease.</p>
    </section>


    <section class="features">

        <div class="destination-card" onclick="location.href='destinations.php'">
            🌍
            <h3>Explore Destinations</h3>
        </div>

        <div class="destination-card" onclick="location.href='destination_details.php'">
            🏨
            <h3>Hotels & Transport</h3>
        </div>

        <div class="destination-card">
            📖
            <h3>Travel Journal</h3>

        </div>

        <div class="destination-card" onclick="location.href='budget.php'">
            💰
            <h3>Budget Planner</h3>
        </div>

    </section>


    <footer>
        <p>© 2026 Trails & Tides</p>
    </footer>

</body>

</html>
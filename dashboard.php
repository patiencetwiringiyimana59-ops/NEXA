
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NEXA | Next Generation Smart Life</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- NAVIGATION -->

<header>

    <div class="logo">
        NEXA
        <span>NEXT GENERATION SMART LIFE</span>
    </div>

    <nav>

        <a href="dashboard.php">Home</a>

        <a href="smart-homes.php">Smart Homes</a>

        <a href="shop.php">Our Products</a>

        <a href="about.php">About</a>

        <a href="team.php">Our Team</a>

        <a href="contacts.php">Contact</a>

        <a href="logout.php" class="logout-link">Logout</a>

    </nav>

</header>


<!-- WELCOME SECTION -->

<div class="dashboard-welcome">

    <div class="dashboard-content">

        <div class="dashboard-tag">
            WELCOME TO THE FUTURE
        </div>

        <h1>
            EXPERIENCE <span>SMART LIVING</span>
            WITH NEXA
        </h1>

        <p>
            Discover a new generation of intelligent living.
            We bring together innovation, technology and
            elegant solutions to transform everyday life.
        </p>

        <a href="smart-homes.php" class="btn">
            EXPLORE SMART HOMES
        </a>

        <a href="shop.php" class="btn-outline">
            EXPLORE PRODUCTS
        </a>

    </div>

</div>


<!-- SERVICES -->

<section>

    <div class="section-heading">

        <h2>EXPLORE NEXA</h2>

        <p>
            Discover intelligent solutions designed for modern living.
        </p>

    </div>

    <div class="service-grid">

        <div class="service-card">

            <div class="service-icon">🏠</div>

            <h3>Smart Homes</h3>

            <p>
                Discover intelligent home automation
                and modern living solutions.
            </p>

            <a href="smart-homes.php">EXPLORE MORE →</a>

        </div>


        <div class="service-card">

            <div class="service-icon">💡</div>

            <h3>Smart Technology</h3>

            <p>
                Explore innovative devices
                that simplify everyday activities.
            </p>

            <a href="shop.php">EXPLORE MORE →</a>

        </div>


        <div class="service-card">

            <div class="service-icon">🔐</div>

            <h3>Smart Security</h3>

            <p>
                Discover modern security
                and intelligent monitoring solutions.
            </p>

            <a href="smart-homes.php">EXPLORE MORE →</a>

        </div>


        <div class="service-card">

            <div class="service-icon">⚙️</div>

            <h3>Automation</h3>

            <p>
                Experience technology that
                makes everyday life easier.
            </p>

            <a href="about.php">EXPLORE MORE →</a>

        </div>

    </div>

</section>


<!-- FEATURE SECTION -->

<section class="feature-section">

    <div class="section-heading">

        <h2>WHY CHOOSE NEXA?</h2>

        <p>
            Innovation meets intelligent living.
        </p>

    </div>

    <div class="feature-grid">

        <div class="feature-card">

            <h3>Modern Innovation</h3>

            <p>
                We embrace modern technology
                to create smarter living experiences.
            </p>

        </div>

        <div class="feature-card">

            <h3>Smart Solutions</h3>

            <p>
                We focus on intelligent solutions
                that improve convenience and efficiency.
            </p>

        </div>

        <div class="feature-card">

            <h3>Quality Experience</h3>

            <p>
                We aim to provide elegant,
                reliable and practical technology solutions.
            </p>

        </div>

        <div class="feature-card">

            <h3>Future Living</h3>

            <p>
                We believe technology should
                make modern living better.
            </p>

        </div>

    </div>

</section>


<!-- PROMOTIONAL VIDEO -->

<section class="video-section">

    <div class="section-heading">

        <h2>DISCOVER THE NEXA EXPERIENCE</h2>

        <p>
            Welcome to Next Generation Smart Life.
        </p>

    </div>

    <video controls autoplay muted playsinline>

        <source src="videos/nexa_advert.mp4" type="video/mp4">

        Your browser does not support video playback.

    </video>

    <p class="video-description">
        NEXA – Next Generation Smart Life.
    </p>

</section>


<!-- FOOTER -->

<footer>

    <h2>NEXA</h2>

    <p>Next Generation Smart Life</p>

    <p>Technology • Innovation • Smart Living</p>

    <p>
        &copy; <?php echo date("Y"); ?>
        NEXA. All Rights Reserved.
    </p>

</footer>

</body>

</html>

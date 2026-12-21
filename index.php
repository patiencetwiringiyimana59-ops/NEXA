
<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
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

<!-- =====================================
     HEADER AND NAVIGATION
===================================== -->

<header>

    <a href="index.php" class="logo">
        NEXA
        <span>NEXT GENERATION SMART LIFE</span>
    </a>

    <nav>

        <a href="index.php">Home</a>

        <a href="smart-homes.php">Smart Homes</a>

        <a href="shop.php">Shop</a>

        <a href="about.php">About</a>

        <a href="team.php">Our Team</a>

        <a href="contacts.php">Contact</a>

        <a href="cart.php">Cart</a>

        <?php if ($isLoggedIn): ?>

            <a href="my-orders.php">My Orders</a>

            <a href="logout.php" class="logout-link">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>

            <a href="register.php" class="logout-link">Register</a>

        <?php endif; ?>

    </nav>

</header>


<!-- =====================================
     HERO VIDEO
===================================== -->

<div class="hero">

    <video autoplay muted loop playsinline>

        <source src="videos/nexa_advert.mp4" type="video/mp4">

        Your browser does not support video playback.

    </video>

    <div class="hero-content">

        <h1>WELCOME TO NEXA</h1>

        <p>
            WE DESIGN AND GIVE THE BEST SMART LIVING LIFE.
            Discover intelligent homes, luxury interiors,
            advanced security and innovative automation.
        </p>

        <a href="smart-homes.php" class="btn">
            DISCOVER SMART LIVING
        </a>

        <a href="shop.php" class="btn-outline">
            EXPLORE OUR SHOP
        </a>

    </div>

</div>


<!-- =====================================
     INTRODUCTION
===================================== -->

<section>

    <div class="section-heading">

        <h2>THE FUTURE OF SMART LIVING</h2>

        <p>
            Discover a new way of living through technology,
            comfort, elegance and innovation.
        </p>

    </div>


    <div class="showcase-grid">


        <!-- SMART LIVING -->

        <div class="showcase-card">

            <img src="images/smart1.jpg" alt="Smart Living">

            <div class="showcase-info">

                <h3>Smart Living</h3>

                <p>
                    Experience intelligent everyday living.
                </p>

                <a href="smart-homes.php" class="btn">
                    DISCOVER
                </a>

            </div>

        </div>


        <!-- LUXURY INTERIORS -->

        <div class="showcase-card">

            <img src="images/smart2.jpg" alt="Luxury Interiors">

            <div class="showcase-info">

                <h3>Luxury Interiors</h3>

                <p>
                    Where modern design meets comfort.
                </p>

                <a href="smart-homes.php" class="btn">
                    DISCOVER
                </a>

            </div>

        </div>


        <!-- SMART SECURITY -->

        <div class="showcase-card">

            <img src="images/smart3.jpg" alt="Smart Security">

            <div class="showcase-info">

                <h3>Smart Security</h3>

                <p>
                    Modern technology for safer living.
                </p>

                <a href="smart-homes.php" class="btn">
                    DISCOVER
                </a>

            </div>

        </div>


        <!-- HOME AUTOMATION -->

        <div class="showcase-card">

            <img src="images/background.jpg" alt="Home Automation">

            <div class="showcase-info">

                <h3>Home Automation</h3>

                <p>
                    Make your home work intelligently.
                </p>

                <a href="smart-homes.php" class="btn">
                    DISCOVER
                </a>

            </div>

        </div>


    </div>

</section>


<!-- =====================================
     SHOP PROMOTION
===================================== -->

<section class="feature-section">

    <div class="section-heading">

        <h2>NEXA SHOP</h2>

        <p>
            Quality tools, materials and equipment
            for modern smart-home installations.
        </p>

        <br>

        <a href="shop.php" class="btn">
            EXPLORE OUR PRODUCTS
        </a>

    </div>

</section>


<!-- =====================================
     ABOUT PROMOTION
===================================== -->

<section>

    <div class="section-heading">

        <h2>INNOVATION. COMFORT. ELEGANCE.</h2>

        <p>
            At NEXA, we bring technology and modern living
            together to create better living experiences.
        </p>

        <br>

        <a href="about.php" class="btn-outline">
            LEARN MORE ABOUT NEXA
        </a>

    </div>

</section>


<!-- =====================================
     FOOTER
===================================== -->

<footer>

    <h2>NEXA</h2>

    <p>Next Generation Smart Life</p>

    <p>
        WE DESIGN AND GIVE THE BEST SMART LIVING LIFE
    </p>

    <p>
        &copy; <?php echo date("Y"); ?>
        NEXA. All Rights Reserved.
    </p>

</footer>


</body>

</html>

<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | NEXA</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#080808;color:white;font-family:Arial,sans-serif}

/* FIXED HEADER */
header{
    position:sticky;top:0;z-index:9999;
    padding:15px 6%;background:rgba(8,8,8,.98);
    display:flex;justify-content:space-between;align-items:center;
    flex-wrap:wrap;gap:15px;border-bottom:1px solid #d6b46a
}
.logo a{font-size:30px;font-weight:bold;color:#d6b46a;letter-spacing:4px;text-decoration:none}
.logo span{display:block;font-size:9px;color:white;letter-spacing:2px}
nav{display:flex;flex-wrap:wrap;justify-content:center;gap:20px}
nav a{color:white;text-decoration:none;font-size:14px;white-space:nowrap}
nav a:hover{color:#d6b46a}

/* HERO */
.hero{
    min-height:430px;display:flex;align-items:center;padding:80px 10%;
    background:linear-gradient(90deg,#080808 20%,rgba(8,8,8,.75)),
    url('images/smart-home.jpg') center/cover
}
.hero-content{max-width:650px}
.hero h1{font-size:clamp(38px,6vw,65px);color:#d6b46a;margin-bottom:20px}
.hero p{color:#ddd;font-size:18px;line-height:1.8}

/* CONTENT */
.section{padding:75px 10%}
.section h2{color:#d6b46a;font-size:32px;margin-bottom:20px}
.section p{color:#bbb;line-height:1.9;font-size:16px}
.about-grid{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;margin-top:35px
}
.about-card{
    background:#111;padding:35px;border:1px solid #393020;
    border-radius:12px;transition:.3s
}
.about-card:hover{border-color:#d6b46a;transform:translateY(-5px)}
.about-card h3{color:#d6b46a;margin-bottom:15px;font-size:22px}
.technology{background:#101010;text-align:center}
.technology h2{margin-bottom:25px}
.technology-grid{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;margin-top:35px
}
.technology-item{padding:30px;background:#080808;border:1px solid #393020;border-radius:10px}
.technology-item h3{color:#d6b46a;margin-bottom:12px}
footer{
    background:#050505;border-top:1px solid #594727;
    text-align:center;padding:30px 15px;color:#888;line-height:1.8
}
footer span{color:#d6b46a}

@media(max-width:800px){
    header{flex-direction:column}
    nav{gap:13px}
    nav a{font-size:13px}
    .section{padding:50px 7%}
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <a href="index.php">NEXA</a>
        <span>NEXT GENERATION SMART LIFE</span>
    </div>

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
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>About NEXA</h1>
        <p>
            Next Generation Smart Life.
            We are passionate about transforming everyday living
            through innovative technology, intelligent automation
            and modern smart solutions.
        </p>
    </div>
</section>

<section class="section">
    <h2>Who We Are</h2>
    <p>
        NEXA — Next Generation Smart Life — is a technology-focused
        brand dedicated to bringing intelligent solutions closer
        to people. We believe technology should make life easier,
        smarter, safer and more convenient.
    </p>

    <div class="about-grid">
        <div class="about-card">
            <h3>Our Mission</h3>
            <p>
                To provide innovative smart technology solutions
                that improve everyday life and create better
                experiences for individuals and businesses.
            </p>
        </div>

        <div class="about-card">
            <h3>Our Vision</h3>
            <p>
                To become a trusted name in smart technology
                by building a future where intelligent systems
                make everyday living more efficient.
            </p>
        </div>

        <div class="about-card">
            <h3>Our Values</h3>
            <p>
                Innovation, quality, creativity, reliability
                and customer satisfaction guide everything
                we do.
            </p>
        </div>
    </div>
</section>

<section class="section technology">
    <h2>What We Focus On</h2>
    <p>
        We explore modern technologies designed to transform
        homes, businesses and everyday experiences.
    </p>

    <div class="technology-grid">
        <div class="technology-item">
            <h3>Smart Homes</h3>
            <p>Intelligent home automation and connected living.</p>
        </div>

        <div class="technology-item">
            <h3>Smart Security</h3>
            <p>Modern security systems and intelligent monitoring.</p>
        </div>

        <div class="technology-item">
            <h3>Innovation</h3>
            <p>Creative ideas for tomorrow's technology.</p>
        </div>

        <div class="technology-item">
            <h3>Smart Solutions</h3>
            <p>Technology designed to simplify everyday activities.</p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?>
    <span>NEXA</span> — Next Generation Smart Life. All Rights Reserved.</p>
</footer>

</body>
</html>

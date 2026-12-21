
<?php
session_start();
require_once "db.php";

$isLoggedIn = isset($_SESSION['user_id']);

$sql = "SELECT * FROM workers ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Unable to load team members: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Team | NEXA</title>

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
.logo a{color:#d6b46a;font-size:30px;font-weight:bold;letter-spacing:4px;text-decoration:none}
.logo span{display:block;color:white;font-size:9px;letter-spacing:2px}
nav{display:flex;flex-wrap:wrap;justify-content:center;gap:20px}
nav a{color:white;text-decoration:none;font-size:14px;white-space:nowrap}
nav a:hover{color:#d6b46a}

/* HERO */
.hero{text-align:center;padding:80px 20px 50px}
.hero h1{color:#d6b46a;font-size:clamp(35px,5vw,55px);margin-bottom:18px}
.hero p{color:#aaa;line-height:1.8}

/* TEAM */
.team-container{padding:30px 8% 90px}
.team-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px
}
.team-card{
    background:#111;border:1px solid #393020;
    border-radius:14px;overflow:hidden;text-align:center;transition:.3s
}
.team-card:hover{transform:translateY(-8px);border-color:#d6b46a}
.team-photo{
    width:100%;height:300px;object-fit:cover;
    display:block;background:#1a1a1a
}
.team-info{padding:25px 15px}
.team-info h3{color:#d6b46a;font-size:21px;margin-bottom:10px}
.team-info .position{color:white;font-size:15px;margin-bottom:15px}
.team-info p{color:#999;font-size:14px;margin:8px 0;overflow-wrap:anywhere}
.empty{
    text-align:center;padding:50px 20px;color:#aaa;
    background:#111;border:1px solid #393020;border-radius:12px
}
footer{
    padding:30px 15px;text-align:center;
    background:#050505;border-top:1px solid #594727;color:#888
}
footer span{color:#d6b46a}

@media(max-width:800px){
    header{flex-direction:column}
    nav{gap:13px}
    nav a{font-size:13px}
    .team-container{padding-left:6%;padding-right:6%}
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
    <h1>Meet Our Team</h1>
    <p>
        The people behind NEXA — Next Generation Smart Life.
        Discover the talented people driving our innovation.
    </p>
</section>

<section class="team-container">

    <?php if ($result->num_rows > 0): ?>

        <div class="team-grid">

            <?php while ($worker = $result->fetch_assoc()): ?>

                <?php
                $photo = !empty($worker['photo'])
                    ? "uploads/workers/" . basename($worker['photo'])
                    : "";
                ?>

                <div class="team-card">

                    <?php if ($photo && file_exists(__DIR__ . "/" . $photo)): ?>

                        <img src="<?php echo htmlspecialchars($photo); ?>"
                             alt="<?php echo htmlspecialchars($worker['full_name']); ?>"
                             class="team-photo">

                    <?php else: ?>

                        <div class="team-photo"
                             style="display:flex;align-items:center;justify-content:center;color:#d6b46a;font-size:55px;">
                            <?php echo htmlspecialchars(strtoupper(substr($worker['full_name'], 0, 1))); ?>
                        </div>

                    <?php endif; ?>

                    <div class="team-info">

                        <h3><?php echo htmlspecialchars($worker['full_name']); ?></h3>

                        <div class="position">
                            <?php echo htmlspecialchars($worker['position']); ?>
                        </div>

                        <?php if (!empty($worker['email'])): ?>
                            <p><?php echo htmlspecialchars($worker['email']); ?></p>
                        <?php endif; ?>

                        <?php if (!empty($worker['phone'])): ?>
                            <p><?php echo htmlspecialchars($worker['phone']); ?></p>
                        <?php endif; ?>

                    </div>
                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="empty">
            <h2>No Team Members Yet</h2>
            <p>Our team members will appear here soon.</p>
        </div>

    <?php endif; ?>

</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?>
    <span>NEXA</span> — Next Generation Smart Life. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php
$result->free();
$conn->close();
?>

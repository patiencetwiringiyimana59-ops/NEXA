
<?php
session_start();
require_once "db.php";

$isLoggedIn = isset($_SESSION['user_id']);

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($full_name === "" || $email === "" ||
        $subject === "" || $message === "") {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO messages (full_name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ssss", $full_name, $email, $subject, $message);

            if ($stmt->execute()) {
                $success = "Your message has been sent successfully!";
            } else {
                $error = "Unable to send your message. Please try again.";
            }

            $stmt->close();

        } else {
            $error = "Database error. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | NEXA</title>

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
.hero{text-align:center;padding:70px 20px 35px}
.hero h1{color:#d6b46a;font-size:48px;margin-bottom:15px}
.hero p{color:#aaa;line-height:1.7}

/* CONTACT */
.contact-container{
    max-width:1100px;margin:30px auto 80px;padding:20px;
    display:grid;grid-template-columns:1fr 1.5fr;gap:35px
}
.contact-info,.contact-form{
    background:#111;border:1px solid #393020;
    border-radius:12px;padding:35px
}
h2{color:#d6b46a;margin-bottom:25px}
.info-item{margin-bottom:25px}
.info-item h3{color:#d6b46a;margin-bottom:8px}
.info-item p{color:#bbb;line-height:1.7;overflow-wrap:anywhere}
.contact-form label{display:block;margin:17px 0 8px;color:#ddd}
.contact-form input,.contact-form textarea{
    width:100%;padding:14px;background:#080808;
    border:1px solid #444;border-radius:6px;color:white;font-size:15px
}
.contact-form input:focus,.contact-form textarea:focus{border-color:#d6b46a;outline:none}
.contact-form textarea{min-height:150px;resize:vertical}
.contact-form button{
    margin-top:22px;padding:14px 30px;background:#d6b46a;
    color:black;border:none;border-radius:6px;font-weight:bold;cursor:pointer
}
.contact-form button:hover{background:#f3d995}
.success{padding:14px;background:#123b24;color:#7dffa7;border-radius:6px;margin-bottom:15px}
.error{padding:14px;background:#451919;color:#ffaaaa;border-radius:6px;margin-bottom:15px}
footer{text-align:center;padding:30px;border-top:1px solid #594727;color:#888}
footer span{color:#d6b46a}

@media(max-width:800px){
    header{flex-direction:column}
    nav{gap:13px}
    nav a{font-size:13px}
    .contact-container{grid-template-columns:1fr;padding:15px}
    .hero h1{font-size:36px}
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
    <h1>Contact Us</h1>
    <p>
        Have a question or want to work with us?
        We would love to hear from you.
    </p>
</section>

<div class="contact-container">

    <div class="contact-info">
        <h2>Get In Touch</h2>

        <div class="info-item">
            <h3>Our Brand</h3>
            <p>NEXA — Next Generation Smart Life</p>
        </div>

        <div class="info-item">
            <h3>Our Location</h3>
            <p>Rwanda</p>
        </div>

        <div class="info-item">
            <h3>Our Services</h3>
            <p>Smart Homes, Smart Security and Smart Technology Solutions.</p>
        </div>

        <div class="info-item">
            <h3>Working With Us</h3>
            <p>
                Send us a message using the form.
                Our team will be happy to hear from you.
            </p>
        </div>
    </div>

    <div class="contact-form">
        <h2>Send Us A Message</h2>

        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Full Name</label>
            <input type="text" name="full_name"
                   placeholder="Enter your full name"
                   maxlength="150" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email"
                   maxlength="150" required>

            <label>Subject</label>
            <input type="text" name="subject"
                   placeholder="Enter message subject"
                   maxlength="200" required>

            <label>Your Message</label>
            <textarea name="message"
                      placeholder="Write your message here..."
                      required></textarea>

            <button type="submit">SEND MESSAGE</button>
        </form>
    </div>

</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?>
    <span>NEXA</span> — Next Generation Smart Life. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php $conn->close(); ?>

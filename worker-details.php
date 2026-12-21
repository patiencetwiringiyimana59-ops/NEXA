
<?php
require_once "db.php";

$worker = null;
$error = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM workers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $worker = $result->fetch_assoc();

    $stmt->close();
}

if (!$worker) {
    $error = "Worker not found.";
}

$photo = "";

if ($worker && !empty($worker['photo'])) {
    $photo = "uploads/workers/" . basename($worker['photo']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Worker Profile | NEXA</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #080d18;
    color: white;
}

header {
    background: #101a2c;
    padding: 25px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: #00d4ff;
    font-size: 28px;
    font-weight: bold;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
}

nav a:hover {
    color: #00d4ff;
}

.container {
    max-width: 950px;
    margin: 70px auto;
    padding: 20px;
}

.profile {
    background: #121e32;
    border: 1px solid #243650;
    border-radius: 18px;
    display: flex;
    flex-wrap: wrap;
    overflow: hidden;
}

.profile img {
    width: 100%;
    max-width: 380px;
    height: 420px;
    object-fit: cover;
}

.details {
    flex: 1;
    min-width: 250px;
    padding: 45px 35px;
}

.details h1 {
    font-size: 32px;
    margin-bottom: 12px;
}

.position {
    color: #00d4ff;
    font-size: 19px;
    margin-bottom: 35px;
}

.info {
    margin-bottom: 22px;
    color: #bdc9d9;
    line-height: 1.6;
}

.info strong {
    display: block;
    color: white;
    margin-bottom: 5px;
}

.back {
    display: inline-block;
    margin-top: 25px;
    padding: 13px 25px;
    background: #00bfe8;
    color: #080d18;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}

.back:hover {
    background: #ffffff;
}

.error {
    text-align: center;
    padding: 70px 20px;
}

footer {
    background: #101a2c;
    text-align: center;
    padding: 25px;
    color: #aab6c8;
}

@media(max-width: 650px) {
    header {
        flex-direction: column;
        gap: 20px;
    }

    nav a {
        margin: 5px;
    }

    .profile img {
        max-width: 100%;
    }

    .details {
        padding: 30px 20px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">NEXA</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="team.php">Our Team</a>
        <a href="about.php">About</a>
        <a href="contacts.php">Contact</a>
    </nav>
</header>

<div class="container">

<?php if ($worker): ?>

    <div class="profile">

        <?php if ($photo && file_exists($photo)): ?>
            <img src="<?php echo htmlspecialchars($photo); ?>"
                 alt="Worker photo">
        <?php else: ?>
            <img src="https://placehold.co/400x420/121e32/00d4ff?text=NEXA"
                 alt="NEXA team member">
        <?php endif; ?>

        <div class="details">

            <h1>
                <?php echo htmlspecialchars($worker['full_name']); ?>
            </h1>

            <p class="position">
                <?php echo htmlspecialchars($worker['position']); ?>
            </p>

            <div class="info">
                <strong>Email</strong>
                <?php echo !empty($worker['email'])
                    ? htmlspecialchars($worker['email'])
                    : "Not provided"; ?>
            </div>

            <div class="info">
                <strong>Phone Number</strong>
                <?php echo !empty($worker['phone'])
                    ? htmlspecialchars($worker['phone'])
                    : "Not provided"; ?>
            </div>

            <a href="team.php" class="back">
                Back to Our Team
            </a>

        </div>

    </div>

<?php else: ?>

    <div class="error">
        <h1>Worker Not Found</h1>
        <p>This team member does not exist.</p>
        <a href="team.php" class="back">Return to Team</a>
    </div>

<?php endif; ?>

</div>

<footer>
    &copy; <?php echo date("Y"); ?>
    NEXA - Next Generation Smart Life.
    All Rights Reserved.
</footer>

</body>
</html>

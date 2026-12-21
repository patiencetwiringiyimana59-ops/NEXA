<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, fullnames, password FROM robots_tbl WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            // Regenerate session ID after login
            session_regenerate_id(true);

            // Store user information
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullnames'] = $user['fullnames'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Incorrect email or password.";

        }

    } else {

        $message = "Incorrect email or password.";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NEXA Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body class="register-page">

<div class="register-container">

    <h1>NEXA ROBOTICS</h1>

    <h2>Customer Login</h2>

    <p style="color: #d6b46a;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Your email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Your password"
            required
        >

        <button type="submit">LOGIN</button>

    </form>

    <p>Don't have an account?</p>

    <a href="register.php">REGISTER HERE</a>

    <br><br>

    <a href="index.php">Back Home</a>

</div>

</body>
</html>

<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullnames = trim($_POST['fullnames']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone_number']);
    $country = trim($_POST['country']);
    $gender = $_POST['gender'];
    $date = $_POST['date_registered'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO robots_tbl
    (fullnames, email, phone_number, country, gender, date_registered, password)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssss",
        $fullnames,
        $email,
        $phone,
        $country,
        $gender,
        $date,
        $hashed_password
    );

    if ($stmt->execute()) {
        $message = "Registration successful! You can now login.";
    } else {
        $message = "Registration failed. This email may already exist.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NEXA Robotics Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="register-page">

<div class="register-container">

    <h1>NEXA ROBOTICS </h1>
    <h2>Create Your Account</h2>

    <p>Join the future of smart living.</p>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <input type="text" name="fullnames"
        placeholder="Enter your full names" required>

        <input type="email" name="email"
        placeholder="Enter your email" required>

        <input type="tel" name="phone_number"
        placeholder="Phone number" required>

        <input type="text" name="country"
        placeholder="Enter your country" required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Date of registration</label>
        <input type="date" name="date_registered" required>

        <input type="password" name="password"
        placeholder="Create password" required>

        <button type="submit">REGISTER NOW</button>

    </form>

    <p>Already have an account?</p>

    <a href="login.php">LOGIN HERE</a>

    <br><br>
    <a href="index.php">Back to Home</a>

</div>

</body>
</html>

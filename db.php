<?php

// Hide errors from website visitors
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "robots";

// Database connection
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = new mysqli(
        $host,
        $username,
        $password,
        $database
    );

    // Set database character encoding
    $conn->set_charset("utf8mb4");

} catch (Throwable $e) {

    // Record technical error privately
    error_log("NEXA DATABASE ERROR: " . $e->getMessage());

    // Show a safe message to visitors
    http_response_code(500);

    die("NEXA is temporarily unavailable. Please try again later.");

}

?>

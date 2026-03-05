<?php
// config/db.php
// Database configuration for Membership Engine

// Replace with your database credentials
$host = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$database = "membership_engine";

// Create database connection using MySQLi Procedural approach
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Error: Could not connect to the database. " . mysqli_connect_error());
}

// Set charset to utf8mb4 for better compatibility
mysqli_set_charset($conn, "utf8mb4");

// Start sessions globally for our app if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

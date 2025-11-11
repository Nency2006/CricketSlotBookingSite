<?php
session_start();

$servername = "localhost";   // Usually stays 'localhost'
$username   = "root";        // Default XAMPP MySQL username
$password   = "";            // Default XAMPP MySQL password (blank)
$dbname     = "playhouse_db"; // Database name from SQL import


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>

<?php
require 'db.php';
session_start();

// OPTIONAL: Check if user is allowed to switch to admin
if ($_SESSION['user_email'] !== 'your.allowed.email@example.com') {
    header('Location: index.php');
    exit;
}

// Get admin account from DB
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['user_name'] = $admin['name'];
    $_SESSION['user_email'] = $admin['email'];
    $_SESSION['role'] = 'admin';

    header('Location: admin_dashboard.php'); // Change to your admin page
    exit;
} else {
    echo "Admin account not found!";
}

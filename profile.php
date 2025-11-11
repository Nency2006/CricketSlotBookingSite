<?php
require 'db.php'; // make sure db.php uses mysqli connection like: $conn = new mysqli(...);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT full_name, email, mobile, role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
   
<body>
    <div class="container py-4">
        <h3>My Profile</h3>
        <table class="table">
            <tr>
                <th>Full Name</th>
                <td><?= htmlspecialchars($user['full_name']) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <tr>
                <th>Mobile</th>
                <td><?= htmlspecialchars($user['mobile']) ?></td>
            </tr>
            <tr>
                <th>Role</th>
                <td><?= htmlspecialchars($user['role']) ?></td>
            </tr>
        </table>
        <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>
</body>

</html>

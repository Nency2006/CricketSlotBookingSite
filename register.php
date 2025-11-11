<?php
require 'db.php'; // make sure db.php uses mysqli: $conn = new mysqli(...);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full   = trim($_POST['full_name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $cpass  = $_POST['confirm_password'] ?? '';
    $role   = trim($_POST['role'] ?? ''); // Role from form

    // Validations
    if (strlen($full) < 3) {
        $errors[] = 'Full name must be at least 3 characters';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    if (!preg_match('/^\d{7,15}$/', $mobile)) {
        $errors[] = 'Invalid mobile number';
    }
    if (strlen($pass) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    if ($pass !== $cpass) {
        $errors[] = 'Passwords do not match';
    }
    if (!in_array($role, ['user', 'admin'], true)) {
        $errors[] = 'Invalid role selected';
    }

    if (empty($errors)) {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->fetch_assoc()) {
            $errors[] = 'Email already registered';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, email, mobile, password_hash, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $full, $email, $mobile, $hash, $role);
            $stmt->execute();

            $_SESSION['flash'] = 'Registration successful. Please login.';
            header('Location: login.php');
            exit;
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('uploads/log_back.jpg') no-repeat center center/cover;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Glassmorphism card */
.container {
    max-width: 580px;
    width: 100%;
    padding: 40px 30px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
    color: #fff;
}
</style>

<body>
    <div class="container py-4">
        <h3>Register</h3>
        <?php if($errors) echo "<div class='alert alert-danger'>".htmlspecialchars($errors[0])."</div>"; ?>
        <form method="post" onsubmit="return validateRegister();">
            <div class="mb-3">
                <input id="full_name" name="full_name" class="form-control" placeholder="Enter Your Full Name"
                    value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <input id="email" name="email" class="form-control" placeholder="Enter Your Email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <input id="mobile" name="mobile" class="form-control" placeholder="Enter Your Mobile"
                    value="<?php echo htmlspecialchars($_POST['mobile'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <input id="password" name="password" type="password" placeholder="Enter Strong Password"
                    class="form-control">
            </div>
            <div class="mb-3">
                <input id="confirm_password" name="confirm_password" placeholder="Enter Confirm Password"
                    type="password" class="form-control">
            </div>
            <div class="mb-3">
                <select name="role" id="role" class="form-control">
                    <option value="">Select Role</option>
                    <option value="admin" <?php echo (($_POST['role'] ?? '') == 'admin') ? 'selected' : ''; ?>>Admin
                    </option>
                    <option value="user" <?php echo (($_POST['role'] ?? '') == 'user') ? 'selected' : ''; ?>>User
                    </option>
                </select>
            </div>
            <button class="btn btn-primary">Register</button> <a href="login.php" class="ms-2">Login</a>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>

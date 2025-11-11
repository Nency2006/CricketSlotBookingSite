<?php
require 'db.php'; // make sure db.php uses $conn = new mysqli(...);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
    if (!$pass) $errors[] = 'Enter password';

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, password_hash, role, full_name FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $u = $result->fetch_assoc();

        if ($u && password_verify($pass, $u['password_hash'])) {
            $_SESSION['user_id']   = $u['id'];
            $_SESSION['user_name'] = $u['full_name'];
            $_SESSION['role']      = $u['role'];

            // redirect
            if ($u['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $errors[] = 'Incorrect credentials';
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    max-width: 480px;
    height: 400px;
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

/* Heading */
.container h3 {
    text-align: center;
    font-size: 1.8rem;
    margin-bottom: 25px;
    font-weight: 600;
}

/* Labels & Inputs */
label {
    font-size: 0.9rem;
    margin-bottom: 6px;
    display: block;
}

.form-control {
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 0;
    color: #fff;
    padding: 8px 2px;
    margin-bottom: 20px;
}

.form-control:focus {
    box-shadow: none;
    border-bottom: 1px solid #fff;
    outline: none;
    background: transparent;
}

/* Buttons */
.btn-primary {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.4);
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    color: #fff;
    font-weight: 500;
    margin-top: 20px;
    transition: background 0.3s ease;
}

.btn-primary:hover {
    background: rgba(255, 255, 255, 0.4);
}

/* Links */
a {
    color: white;
    font-weight: bold;
    font-size: 0.9rem;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Alert box */
.alert {
    border-radius: 6px;
    padding: 8px 12px;
}

.input-group-custom {
    position: relative;
}

.input-group-custom i {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(47, 45, 45, 0.7);
    font-size: 16px;
}

.input-group-custom .fa-envelope,
.input-group-custom .fa-lock {
    left: 10px;
}

.input-group-custom .toggle-password {
    right: 10px;
    cursor: pointer;
}

.input-group-custom .form-control {
    padding-left: 35px;
    padding-right: 35px;
}
</style>

<body>
    <div class="container py-4">
        <h3>Login</h3>
        <?php 
        if ($errors) {
            echo "<div class='alert alert-danger'>" . htmlspecialchars($errors[0]) . "</div>";
        } 
        if (!empty($_SESSION['flash'])) {
            echo "<div class='alert alert-success'>" . htmlspecialchars($_SESSION['flash']) . "</div>";
            unset($_SESSION['flash']);
        } 
        ?>
        <form method="post" onsubmit="return validateLogin();">
            <div class="mb-3 input-group-custom">
                <i class="fa-solid fa-envelope"></i>
                <input id="login_email" name="email" placeholder="Enter Your Mail" class="form-control"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="mb-3 input-group-custom">
                <i class="fa-solid fa-lock"></i>
                <input id="login_password" name="password" type="password" placeholder="Enter Your Password"
                    class="form-control">
            </div>
            <p>Don't have an account ? please<a href="register.php" class="ms-2">Register</a> </p>
            <button class="btn btn-primary">Login</button>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>
</html>

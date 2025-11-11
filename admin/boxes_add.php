<?php
require '../db.php';
// if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ header('Location: ../login.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $location = trim($_POST['location']);
    $address  = trim($_POST['address']);
    $price    = trim($_POST['price']);

    if (!$name) $errors[] = 'Enter name';
    if (!$location) $errors[] = 'Enter location';
    if (!is_numeric($price)) $errors[] = 'Invalid price';

    $img = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = uniqid('v_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $img);
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO boxes (name, location, address, price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $name, $location, $address, $price, $img);
        $stmt->execute();
        $stmt->close();

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Add Venue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-4">
        <h3>Add Venue</h3>
        <!-- <?php if($errors) echo "<div class='alert alert-danger'>".htmlspecialchars($errors[0])."</div>"; ?> -->
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3"><label>Name</label><input name="name" class="form-control"></div>
            <div class="mb-3"><label>Location</label><input name="location" class="form-control"></div>
            <div class="mb-3"><label>Address</label><textarea name="address" class="form-control"></textarea></div>
            <div class="mb-3"><label>Price</label><input name="price" class="form-control"></div>
            <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
            <button class="btn btn-success">Add</button> 
            <a class="btn btn-secondary" href="index.php">Back</a>
        </form>
    </div>
</body>

</html>

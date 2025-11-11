<?php
require '../db.php';
// if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ header('Location: ../login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch existing venue
$stmt = mysqli_prepare($conn, "SELECT * FROM boxes WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$box = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$box) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $address = trim($_POST['address']);
    $price = trim($_POST['price']);

    if (!is_numeric($price)) {
        $errors[] = 'Invalid price';
    }

    $img = $box['image'];

    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = uniqid('v_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $img);
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "UPDATE boxes SET name=?, location=?, address=?, price=?, image=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssssi", $name, $location, $address, $price, $img, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Venue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-4">
        <h3>Edit Venue</h3>
        <?php if ($errors) echo "<div class='alert alert-danger'>" . htmlspecialchars($errors[0]) . "</div>"; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Name</label>
                <input name="name" value="<?php echo htmlspecialchars($box['name']); ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Location</label>
                <input name="location" value="<?php echo htmlspecialchars($box['location']); ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"><?php echo htmlspecialchars($box['address']); ?></textarea>
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input name="price" value="<?php echo htmlspecialchars($box['price']); ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                <?php if ($box['image']) echo "<img src='../uploads/" . htmlspecialchars($box['image']) . "' style='height:50px;margin-top:8px'>"; ?>
            </div>
            <button class="btn btn-success">Save</button>
            <a class="btn btn-secondary" href="index.php">Back</a>
        </form>
    </div>
</body>

</html>

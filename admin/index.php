<?php
require '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['flash'] = 'You have to first create an admin account before you can switch to admin.';
    header('Location: ../login.php');
    exit;
}

// Fetch all venues
$sql = "SELECT * FROM boxes ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$boxes = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $boxes[] = $row;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Admin Dashboard</h3>
            <div>
                <a class="btn btn-secondary" href="view_bookings.php">View Bookings</a>
                <a class="btn btn-danger" href="../logout.php">Logout</a>
            </div>
        </div>

        <a class="btn btn-success my-3" href="boxes_add.php">Add Venue</a>
        <a class="btn btn-secondary" href="../index.php">Back to Home Page</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th></th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($boxes as $i => $b) {
                    echo "<tr>
                            <td>" . ($i + 1) . "</td>
                            <td>" . htmlspecialchars($b['name']) . "</td>
                            <td>" . htmlspecialchars($b['location']) . "</td>
                            <td>₹" . number_format($b['price'], 2) . "</td>
                            <td>" . ($b['image'] ? "<img src='../uploads/" . htmlspecialchars($b['image']) . "' style='height:40px' >" : "") . "</td>
                            <td>
                                <a class='btn btn-sm btn-primary' href='boxes_edit.php?id=" . $b['id'] . "'>Edit</a>
                                <a class='btn btn-sm btn-danger' href='boxes_delete.php?id=" . $b['id'] . "' onclick=\"return confirm('Delete?')\">Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>

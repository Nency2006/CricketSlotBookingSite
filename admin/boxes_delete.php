<?php
require '../db.php';
// if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ header('Location: ../login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    // Get image filename first
    $stmt = mysqli_prepare($conn, "SELECT image FROM boxes WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $b = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    // If image exists, delete the file
    if ($b && $b['image'] && file_exists('../uploads/' . $b['image'])) {
        unlink('../uploads/' . $b['image']);
    }

    // Delete the record from DB
    $stmt = mysqli_prepare($conn, "DELETE FROM boxes WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header('Location: index.php');
exit;
?>

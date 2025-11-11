<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare("
    SELECT b.*, bx.name AS box_name 
    FROM bookings b 
    JOIN boxes bx ON b.box_id = bx.id 
    WHERE b.user_id = ? 
    ORDER BY b.booking_date DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .table-wrapper {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.05);
    }

    .table-heading {
        background-color: #d4f5d0;
        color: #1a3c1a;
        padding: 12px 15px;
        font-weight: bold;
        font-size: 18px;
        border-bottom: 1px solid #c6eac2;
    }

    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 14px;
    }

    .custom-table thead {
        background-color: #d4f5d0;
        color: #1a3c1a;
        font-weight: bold;
    }

    .custom-table th,
    .custom-table td {
        padding: 12px 15px;
        text-align: left;
    }

    .custom-table tbody tr {
        background-color: #ffffff;
    }

    .custom-table tbody tr:nth-child(even) {
        background-color: #f5fff8;
    }

    .custom-table tbody tr:hover {
        background-color: #e2f9e6;
    }

    .table-container {
        background: #f0fff4;
        padding: 15px;
        border-radius: 10px;
    }

    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 14px;
        overflow: hidden;
        border-radius: 8px;
    }

    .custom-table thead {
        background-color: #d4f5d0;
        color: #1a3c1a;
        font-weight: bold;
    }

    .custom-table th,
    .custom-table td {
        padding: 12px 15px;
        text-align: left;
    }

    .custom-table tbody tr {
        background-color: #ffffff;
    }

    .custom-table tbody tr:nth-child(even) {
        background-color: #f5fff8;
    }

    .custom-table tbody tr:hover {
        background-color: #e2f9e6;
    }

    .custom-table th:first-child {
        border-top-left-radius: 8px;
    }

    .custom-table th:last-child {
        border-top-right-radius: 8px;
    }

    .custom-table tr:last-child td:first-child {
        border-bottom-left-radius: 8px;
    }

    .custom-table tr:last-child td:last-child {
        border-bottom-right-radius: 8px;
    }
    </style>
</head>

<body>
    <div class="container py-4">
        <h3 class="mb-3">My Bookings</h3>
        <a class="btn btn-dark btn-sm" href="index.php">Back To Home</a>

        <?php if (!$bookings): ?>
        <div class="alert alert-success">No bookings</div>
        <?php else: ?>
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Venue</th>
                        <th>Date</th>
                        <th>Slot</th>
                        <th>Booked At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $i => $b): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($b['box_name']) ?></td>
                        <td><?= htmlspecialchars($b['booking_date']) ?></td>
                        <td><?= htmlspecialchars($b['time_slot']) ?></td>
                        <td><?= htmlspecialchars($b['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>

</html>

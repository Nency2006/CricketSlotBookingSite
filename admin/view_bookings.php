<?php
require '../db.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ 
    header('Location: ../login.php'); 
    exit; 
}

$sql = "SELECT bk.*, u.full_name, bx.name AS box_name 
        FROM bookings bk 
        JOIN users u ON bk.user_id=u.id 
        JOIN boxes bx ON bk.box_id=bx.id 
        ORDER BY bk.booking_date DESC";

$result = mysqli_query($conn, $sql);
$bookings = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>All Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: #f0fff4;
    }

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
        <div class="table-wrapper">
            <div class="table-heading d-flex justify-content-between align-items-center">
                <span>All Bookings</span>
                <a class="btn btn-success btn-sm" href="index.php">Back</a>
            </div>
            <?php if(!$bookings): ?>
            <div class="p-3">No bookings</div>
            <?php else: ?>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>User</th>
                        <th>Venue</th>
                        <th>Date</th>
                        <th>Slot</th>
                        <th>Booked At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $i=>$b){ ?>
                    <tr>
                        <td><?php echo $i+1; ?></td>
                        <td><?php echo htmlspecialchars($b['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['box_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
                        <td><?php echo htmlspecialchars($b['time_slot']); ?></td>
                        <td><?php echo htmlspecialchars($b['created_at']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>

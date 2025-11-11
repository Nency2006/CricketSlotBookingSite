<?php
require 'db.php'; // make sure db.php creates $conn = new mysqli(...);
if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch box details
$stmt = $conn->prepare("SELECT * FROM boxes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$box = $result->fetch_assoc();
$stmt->close();

if (!$box) { 
    $_SESSION['flash'] = 'Venue not found'; 
    header('Location: index.php'); 
    exit; 
}

$images = ['uploads/'.$box['image'], 'uploads/venue_alt1.jpg', 'uploads/venue_alt2.jpg'];

// Step 1: Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    $_SESSION['temp_booking'] = [
        'box_id' => $box['id'],
        'booking_date' => $_POST['booking_date'] ?? '',
        'time_slot' => $_POST['time_slot'] ?? ''
    ];
    $showPayment = true;
}

// Step 2: Handle payment confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    if (isset($_SESSION['temp_booking'])) {
        $bk = $_SESSION['temp_booking'];
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, box_id, booking_date, time_slot, created_at) VALUES (?,?,?,?,NOW())");
        $stmt->bind_param("iiss", $_SESSION['user_id'], $bk['box_id'], $bk['booking_date'], $bk['time_slot']);
        $stmt->execute();
        $stmt->close();

        unset($_SESSION['temp_booking']);
        $_SESSION['flash'] = "Payment successful! Booking confirmed.";
        header("Location: mybookings.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($box['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container"><a class="navbar-brand brand" href="index.php">Playhouse</a></div>
    </nav>
    <div class="container py-4">
        <div class="row">
            <div class="col-md-7">
                <div class="mb-3 venue-gallery">
                    <?php foreach($images as $img): ?>
                        <img src="<?php echo $img; ?>" alt="g" onerror="this.style.display='none'">
                    <?php endforeach; ?>
                </div>
                <h3><?php echo htmlspecialchars($box['name']); ?></h3>
                <p class="text-muted"><?php echo htmlspecialchars($box['address']); ?></p>
            </div>
            <div class="col-md-5">
                <div class="card p-3">
                    <?php if (!isset($showPayment)) { ?>
                        <!-- Step 1: Booking Form -->
                        <h5>Book a Slot</h5>
                        <p class="mb-1"><strong>Price:</strong> ₹ <?php echo number_format($box['price'],2); ?> / hr</p>
                        <form method="post">
                            <div class="mb-3">
                                <label>Date</label>
                                <input type="date" name="booking_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Time Slot</label>
                                <select name="time_slot" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <?php 
                                    $slots = ["06:00 - 07:00","07:00 - 08:00","08:00 - 09:00","09:00 - 10:00","17:00 - 18:00","18:00 - 19:00","19:00 - 20:00","20:00 - 21:00"];
                                    foreach($slots as $s) echo "<option>".htmlspecialchars($s)."</option>";
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="confirm_booking" class="btn btn-accent w-100">Confirm Booking</button>
                        </form>
                    <?php } else { ?>
                        <!-- Step 2: Payment Form -->
                        <h5>Select Payment Method</h5>
                        <form method="post">
                            <div class="mb-2">
                                <label><input type="radio" name="payment_method" value="credit_card" required> Credit/Debit Card</label>
                            </div>
                            <div class="mb-2">
                                <label><input type="radio" name="payment_method" value="upi"> UPI</label>
                            </div>
                            <div class="mb-2">
                                <label><input type="radio" name="payment_method" value="netbanking"> Net Banking</label>
                            </div>
                            <div class="mb-2">
                                <label><input type="radio" name="payment_method" value="cod"> Cash</label>
                            </div>
                            <button type="submit" name="confirm_payment" class="btn btn-success w-100">Confirm Payment</button>
                        </form>
                    <?php } ?>
                </div>
                <div class="mt-3 card p-3">
                    <h6>Contact & Amenities</h6>
                    <p class="small text-muted mb-0">Lights • Changing Rooms • Parking</p>
                    <p class="small text-muted">Phone: +91 90000 00000</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

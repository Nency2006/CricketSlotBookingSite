<?php
require 'db.php'; // This should now provide $conn (MySQLi connection)

// Validate box_id
if(!isset($_GET['box_id'])){ 
  header('Location: index.php'); 
  exit; 
}
$box_id = (int)$_GET['box_id'];

// Fetch venue
$stmt = $conn->prepare("SELECT * FROM boxes WHERE id=?");
$stmt->bind_param("i", $box_id);
$stmt->execute();
$result = $stmt->get_result();
$box = $result->fetch_assoc();
$stmt->close();

if(!$box){ 
  $_SESSION['flash'] = 'Venue not found'; 
  header('Location: index.php'); 
  exit; 
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!isset($_SESSION['user_id'])){ 
    $_SESSION['return_to'] = "book.php?box_id=" . $box_id; 
    header('Location: login.php'); 
    exit; 
  }

  $date = $_POST['booking_date'] ?? ''; 
  $slot = $_POST['time_slot'] ?? '';
  $errors = [];

  if(!$date || !$slot) {
    $errors[] = 'Pick date and slot';
  } else {
    // Check if slot already booked
    $stmt = $conn->prepare("SELECT id FROM bookings WHERE box_id=? AND booking_date=? AND time_slot=?");
    $stmt->bind_param("iss", $box_id, $date, $slot);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->fetch_assoc()){
      $errors[] = 'Slot already booked';
    }
    $stmt->close();
  }

  if(empty($errors)){
    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, box_id, booking_date, time_slot) VALUES (?,?,?,?)");
    $stmt->bind_param("iiss", $_SESSION['user_id'], $box_id, $date, $slot);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = 'Booked ' . htmlspecialchars($date) . ' (' . htmlspecialchars($slot) . ')';
    header('Location: index.php'); 
    exit;
  } else {
    $_SESSION['flash'] = $errors[0]; 
    header('Location: venue.php?id=' . $box_id); 
    exit;
  }
} else { 
  header('Location: venue.php?id=' . $box_id); 
  exit; 
}
?>

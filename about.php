<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us – Playhouse</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      color: #333;
      line-height: 1.6;
    }
    .main-container {
      max-width: 900px;
      margin: 60px auto;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .main-container h1 {
      font-size: 2.5rem;
      font-weight: 700;
      text-align: center;
      color: #121212ff;
      margin-bottom: 20px;
    }
    .main-container p {
      font-size: 1.1rem;
      margin-bottom: 20px;
    }
    .vision, .mission {
      margin-top: 30px;
    }
    .vision h2, .mission h2 {
      font-size: 1.8rem;
      color: #121212ff;
      margin-bottom: 10px;
    }
    .key-points {
      margin-top: 30px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
      gap: 20px;
    }
    .key-points div {
      background: #f1f1f1;
      border-radius: 8px;
      padding: 15px;
      font-weight: 500;
    }
    footer {
      text-align: center;
      margin: 60px 0 20px 0;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="main-container">
    <h1>About Us</h1>
    <p>
      Welcome to <strong>Playhouse</strong> — your one-stop digital platform to book box cricket turfs across the city with just a few clicks.
      Whether you're planning a casual weekend match or organizing serious practice sessions, we empower players with:
      transparent pricing, real-time availability, and seamless booking experience.
    </p>
    <div class="vision">
      <h2>Our Vision</h2>
      <p>
        To be the premier and most trusted platform connecting cricket enthusiasts with accessible and well-maintained turfs,
        enabling everyone to enjoy the game without hassle.
      </p>
    </div>
    <div class="mission">
      <h2>Our Mission</h2>
      <p>
        To simplify turf bookings by offering real-time slot availability, secure transactions, and an intuitive user interface —
        all backed by reliable customer support.
      </p>
    </div>
    <div class="key-points">
      <div>Real-time Slot Availability</div>
      <div>Safe & Secure Booking Process</div>
      <div>Wide Range of Verified Turfs</div>
      <div>Responsive Customer Support</div>
    </div>
  </div>
  <footer>
    &copy; <?php echo date("Y"); ?> Playhouse — All Rights Reserved.
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

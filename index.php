<?php
require 'db.php'; // db.php must provide $conn (mysqli connection)

// Fetch all boxes
$result = $conn->query("SELECT * FROM boxes ORDER BY created_at DESC");
$boxes = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $boxes[] = $row;
    }
}

$flash = $_SESSION['flash'] ?? null; 
unset($_SESSION['flash']);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Playhouse - Box Cricket Booking</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<style>
    .why-choose-us {
    background: #f9f9f9;
    padding: 60px 20px;
    text-align: center;
}

.why-choose-us .section-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: #222;
    text-transform: uppercase;
}

.why-choose-us .section-intro {
    font-size: 1.1rem;
    color: #555;
    max-width: 700px;
    margin: 0 auto 40px auto;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.feature-box {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feature-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.feature-box h3 {
    font-size: 1.4rem;
    margin-bottom: 12px;
    color: #007BFF; /* Cricket theme highlight */
}

.feature-box p {
    font-size: 1rem;
    color: #444;
    line-height: 1.6;
}
.page-links{
    text-align: center;
}
</style>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand brand" href="/playhouse_full/index.php">
                <img src="uploads/playhouse.jpg" alt="">Playhouse
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <input id="searchInput" oninput="filterBoxes()" class="form-control form-control-sm me-2"
                    placeholder="Search city or venue">
                <?php if(isset($_SESSION['user_id'])): ?>
                <a class="btn btn-outline-success btn-sm" href="mybookings.php">My Bookings</a>
                <li class="nav-item dropdown text-center" style="list-style: none;">
                    <a class="nav-link dropdown-toggle d-flex flex-column align-items-center" href="#" id="userDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fa-2x mb-1"></i>
                        <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end text-start" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="fa-solid fa-id-card me-2"></i> My Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="admin/index.php">
                                <i class="fa-solid fa-user-shield me-2"></i> Switch to Admin
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <?php else: ?>
                <a class="btn btn-success btn-sm" href="login.php">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 style="font-weight:700">Book Box Cricket Turfs Near You</h1>
                    <p class="text-muted">Find the best turfs, compare prices and book instantly — perfect for weekend
                        matches and practice sessions.</p>
                </div>
                
            </div>
        </div>
    </section>

    <div class="container mt-4">
        <?php if($flash): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($flash); ?></div>
        <?php endif; ?>
        <div class="row g-3">
            <?php foreach($boxes as $b): ?>
            <div class="col-sm-6 col-lg-4 card-box" 
                data-name="<?php echo htmlspecialchars($b['name']); ?>" 
                data-location="<?php echo htmlspecialchars($b['location']); ?>">
                <div class="card">
                    <img src="<?php echo $b['image'] ? 'uploads/'.$b['image'] : 'uploads/default.png'; ?>"
                        class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($b['name']); ?></h5>
                        <p class="location"><?php echo htmlspecialchars($b['location']); ?></p>
                        <p class="small text-muted mb-1"><?php echo htmlspecialchars($b['address']); ?></p>
                        <div class="card-actions">
                            <div>
                                <div class="price">₹ <?php echo number_format($b['price'],2); ?>/hr</div>
                                <div class="badge-spot mt-1">4.6 ★ • Turf</div>
                            </div>
                            <div>
                                <a class="btn btn-outline-secondary btn-sm me-2"
                                    href="venue.php?id=<?php echo $b['id']; ?>">View</a>
                                <a class="btn btn-accent btn-sm" href="book.php?box_id=<?php echo $b['id']; ?>">Book</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($boxes)): ?>
            <div class="col-12">
                <div class="alert alert-info">No venues yet.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
<!-- index.php -->

<!-- After your box details section, add this -->
<section class="why-choose-us">
    <div class="container">
        <h2 class="section-title">Why Choose Us?</h2>
        <p class="section-intro">
            Discover, compare, and book box cricket facilities online in minutes. 
            Choose your location, activity, and preferred time slots effortlessly!
        </p>

        <div class="features-grid">
            <div class="feature-box">
                <h3>Real-Time Availability</h3>
                <p>
                    Check the real-time availability of Box Cricket venues and facilities 
                    to ensure your plans align perfectly with your schedule. 
                    No more waiting or uncertainty; get instant confirmation!
                </p>
            </div>

            <div class="feature-box">
                <h3>Secure Payment Options</h3>
                <p>
                    Rest assured with our secure payment gateway. We accept all major 
                    credit/debit cards, UPI, and provide seamless transactions for a 
                    smooth booking experience every time.
                </p>
            </div>

            <div class="feature-box">
                <h3>Dedicated Customer Support</h3>
                <p>
                    Our dedicated support team is always available to assist you with 
                    bookings or inquiries. We're here to ensure your experience is smooth 
                    and enjoyable.
                </p>
            </div>
        </div>
    </div>
</section>

 <div class="page-links">
    <a href="about.php" style="margin: 0 20px; text-decoration: none; font-size: 18px; color: #007BFF; font-weight: 500;" class="btn-link">About Us</a> |
    <a href="contact.php" style="margin: 0 20px; text-decoration: none; font-size: 18px; color: #007BFF; font-weight: 500;" class="btn-link">Contact Us</a> 
  </div>

<!-- ✅ Footer -->
<footer class="bg-dark text-white text-center p-3">
  &copy; <?php echo date("Y"); ?> Box Cricket Slot Provider. All Rights Reserved.
</footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>

   
</body>
</html>

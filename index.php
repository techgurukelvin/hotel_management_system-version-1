<?php
session_start();
require_once 'config.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center text-white d-flex align-items-center justify-content-center" style="height: 100vh; background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/hotel_hero.jpg') center/cover no-repeat;">
  <div class="container">
    <h1 class="display-4 fw-bold mb-3">Welcome to MyHotel</h1>
    <p class="lead mb-4">Experience comfort, luxury, and style — all in one place.</p>

    <?php if (!isset($_SESSION["user_id"])): ?>
      <div>
        <a href="login.php" class="btn btn-primary btn-lg px-4 me-3">Login</a>
        <a href="register.php" class="btn btn-outline-light btn-lg px-4">Register</a>
      </div>
    <?php else: ?>
      <a href="customer/dashboard.php" class="btn btn-success btn-lg px-4">Go to Dashboard</a>
    <?php endif; ?>
  </div>
</section>

<?php 
// Only show rooms if logged in
if (isset($_SESSION["user_id"])): 
?>
<div class="container py-5">
  <h2 class="text-center mb-4">Available Rooms</h2>
  <div class="row">
    <?php
    $result = $conn->query("SELECT * FROM rooms WHERE status='Available'");
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100 border-0 rounded-4 overflow-hidden">
            <img src="assets/uploads/' . htmlspecialchars($row['image']) . '" class="card-img-top" alt="Room Image" style="height:230px; object-fit:cover;">
            <div class="card-body">
              <h5 class="card-title fw-bold">' . htmlspecialchars($row['room_type']) . '</h5>
              <p class="card-text text-muted mb-2">Price per night: <strong>KES ' . number_format($row['price'], 2) . '</strong></p>
              <a href="customer/book_room.php?id=' . $row['id'] . '" class="btn btn-primary w-100">Book Now</a>
            </div>
          </div>
        </div>';
      }
    } else {
      echo '<p class="text-center text-muted">No rooms available at the moment.</p>';
    }
    ?>
  </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

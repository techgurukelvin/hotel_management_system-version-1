<?php
session_start();
require_once '../config.php';

// ✅ Restrict access to customers only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "customer") {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php';
?>

<!-- 🌄 Hero Section -->
<section class="hero-section position-relative text-center text-white" 
         style="background: url('../assets/images/hotel-bg.jpg') center/cover no-repeat; height: 350px;">
  <div class="overlay position-absolute top-0 start-0 w-100 h-100" 
       style="background: rgba(0,0,0,0.55);"></div>
  <div class="hero-content position-relative d-flex flex-column justify-content-center align-items-center h-100">
    <h1 class="fw-bold display-5">Welcome, <?= htmlspecialchars($_SESSION["username"]) ?> 👋</h1>
    <p class="lead">Your personalized hotel dashboard — manage everything in one place</p>
  </div>
</section>

<!-- 📦 Main Dashboard Content -->
<div class="container py-5">
  <div class="text-center mb-5">
    <h3 class="fw-bold text-primary">Dashboard Overview</h3>
    <p class="text-muted">Manage your bookings, view payments, and explore new rooms easily.</p>
  </div>

  <div class="row g-4 justify-content-center">

    <!-- Book Room -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 text-center h-100">
        <div class="card-body p-4">
          <h5 class="card-title text-success">🏨 Book a Room</h5>
          <p class="card-text text-muted">Explore available rooms and make your reservation instantly.</p>
          <a href="book_room.php" class="btn btn-success w-100">Book Now</a>
        </div>
      </div>
    </div>

    <!-- My Bookings -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 text-center h-100">
        <div class="card-body p-4">
          <h5 class="card-title text-primary">📅 My Bookings</h5>
          <p class="card-text text-muted">Track all your current and past bookings anytime.</p>
          <a href="my_bookings.php" class="btn btn-primary w-100">View Bookings</a>
        </div>
      </div>
    </div>

    <!-- Payments -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 text-center h-100">
        <div class="card-body p-4">
          <h5 class="card-title text-warning">💳 Payments</h5>
          <p class="card-text text-muted">View your payment history or make new payments securely.</p>
          <a href="payment.php" class="btn btn-warning w-100 text-white">Manage Payments</a>
        </div>
      </div>
    </div>

  </div>

  <div class="text-center mt-5">
    <a href="../logout.php" class="btn btn-danger btn-lg px-4">Logout</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>

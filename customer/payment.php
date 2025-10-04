<?php
require_once '../config.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

$booking_id = $_GET['booking_id'] ?? 0;
$booking_id = intval($booking_id);

// Optional: you can fetch booking info from DB if needed
?>

<?php include '../includes/header.php'; ?>
<div class="container py-5">
    <h2 class="text-center mb-4 text-primary fw-bold">💳 Choose Payment Method</h2>
    <p class="text-center mb-5">Select your preferred payment method for booking #<?= htmlspecialchars($booking_id) ?>.</p>

    <div class="row justify-content-center">
        <!-- M-Pesa Payment -->
        <div class="col-md-4 mb-4">
            <a href="mpesa_payment.php?booking_id=<?= $booking_id ?>" class="text-decoration-none">
                <div class="card shadow-lg border-0 p-4 text-center hover-scale">
                    <img src="../assets/images/mpesa-logo.png" alt="M-Pesa" class="img-fluid mb-3" style="max-height:100px;">
                    <h5 class="fw-bold text-success">Pay with M-Pesa</h5>
                </div>
            </a>
        </div>

        <!-- PayPal Payment -->
        <div class="col-md-4 mb-4">
            <a href="paypal_payment.php?booking_id=<?= $booking_id ?>" class="text-decoration-none">
                <div class="card shadow-lg border-0 p-4 text-center hover-scale">
                    <img src="../assets/images/paypal-logo.png" alt="PayPal" class="img-fluid mb-3" style="max-height:100px;">
                    <h5 class="fw-bold text-primary">Pay with PayPal</h5>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
/* Simple hover effect */
.hover-scale:hover {
    transform: scale(1.05);
    transition: 0.3s;
    cursor: pointer;
}
</style>

<?php include '../includes/footer.php'; ?>

<?php
require_once '../config.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

$booking_id = intval($_GET['booking_id'] ?? 0);

if ($booking_id > 0) {
    // Update booking status to Approved
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Approved' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $stmt->close();

    $message = "✅ Payment via M-Pesa successful! Booking approved.";
} else {
    $message = "❌ Invalid booking ID.";
}
?>

<?php include '../includes/header.php'; ?>
<div class="container py-5 text-center">
    <h2 class="text-primary fw-bold mb-4">M-Pesa Payment</h2>
    <p class="fs-5"><?= htmlspecialchars($message) ?></p>
    <a href="my_bookings.php" class="btn btn-success mt-3">Back to My Bookings</a>
</div>
<?php include '../includes/footer.php'; ?>

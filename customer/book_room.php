<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["username"]) || $_SESSION["username"] == "") {
    header("Location: ../login.php");
    exit();
}

$room_id = intval($_GET['id'] ?? 0);

// Fetch room details
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    die("Room not found.");
}

$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $check_in = $_POST["check_in"];
    $check_out = $_POST["check_out"];

    $in = new DateTime($check_in);
    $out = new DateTime($check_out);
    $days = $out->diff($in)->days;

    if ($days < 1) {
        $errorMsg = "Check-out date must be after check-in date.";
    } else {
        $total_price = $days * $room['price_per_night'];
        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, total_price, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("iissd", $user_id, $room_id, $check_in, $check_out, $total_price);

        if ($stmt->execute()) {
            $conn->query("UPDATE rooms SET status='Booked' WHERE id=$room_id");
            $successMsg = "Booking successful! Redirecting to My Bookings...";
            echo "<script>setTimeout(function() { window.location.href = 'my_bookings.php'; }, 2000);</script>";
        } else {
            $errorMsg = "Error: Could not complete booking.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Room | MyHotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .room-card img { height: 100%; object-fit: cover; border-radius: 0.5rem; }
        .card-shadow { box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); }
        .btn-primary { background-color: #0d6efd; border-color: #0d6efd; }
        .btn-primary:hover { background-color: #0b5ed7; border-color: #0a58ca; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">🏨 MyHotel</a>
        <div class="d-flex">
            <a href="my_bookings.php" class="btn btn-light me-2">📅 My Bookings</a>
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<!-- Booking Section -->
<div class="container py-5">
    <div class="card card-shadow overflow-hidden rounded-4">
        <div class="row g-0">
            <!-- Room Image -->
            <div class="col-md-5">
                <img src="../assets/uploads/<?php echo htmlspecialchars($room['image']); ?>" class="img-fluid h-100 p-2" alt="Room Image">
            </div>

            <!-- Room Details & Booking Form -->
            <div class="col-md-7">
                <div class="card-body p-5">
                    <h2 class="text-primary fw-bold mb-3"><?php echo htmlspecialchars($room['room_type']); ?></h2>
                    <p class="text-muted mb-3"><?php echo htmlspecialchars($room['description'] ?? 'No description available.'); ?></p>
                    <ul class="list-unstyled mb-4">
                        <li><strong>Room Number:</strong> <?php echo htmlspecialchars($room['room_number']); ?></li>
                        <li><strong>Price per Night:</strong> <span class="text-success fw-bold">Ksh <?php echo number_format($room['price_per_night']); ?></span></li>
                    </ul>

                    <!-- Success/Error Messages -->
                    <?php if($successMsg): ?>
                        <div class="alert alert-success"><?php echo $successMsg; ?></div>
                    <?php elseif($errorMsg): ?>
                        <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
                    <?php endif; ?>

                    <!-- Booking Form -->
                    <form method="POST" class="mt-3">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-In Date</label>
                                <input type="date" name="check_in" class="form-control form-control-lg" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-Out Date</label>
                                <input type="date" name="check_out" class="form-control form-control-lg" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Confirm Booking</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-3 text-muted border-top">
    © 2025 MyHotel. All Rights Reserved.
</footer>

</body>
</html>

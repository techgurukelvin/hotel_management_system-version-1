<?php
session_start();
require_once "../config.php";

// Redirect if not logged in
if (!isset($_SESSION["username"]) || $_SESSION["username"] == "") {
    header("Location: ../login.php");
    exit();
}

// Fetch all available rooms
$stmt = $conn->prepare("SELECT * FROM rooms WHERE status='Available' ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Rooms | MyHotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .room-card img { height: 200px; object-fit: cover; }
        .room-card:hover { transform: scale(1.02); transition: 0.3s; }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center text-primary fw-bold">🏨 Available Rooms</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while ($room = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card room-card shadow-sm rounded">
                        <img src="../assets/uploads/<?php echo htmlspecialchars($room['image']); ?>" class="card-img-top" alt="Room Image">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($room['room_type']); ?></h5>
                            <p class="card-text">
                                <strong>Room Number:</strong> <?php echo htmlspecialchars($room['room_number']); ?><br>
                                <strong>Price per night:</strong> Ksh <?php echo number_format($room['price_per_night']); ?>
                            </p>
                            <a href="book_room.php?id=<?php echo $room['id']; ?>" class="btn btn-primary w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center shadow-sm">
            No available rooms at the moment.<br>
            Please check back later.
        </div>
    <?php endif; ?>
</div>

<footer class="text-center py-3 text-muted border-top">
    © 2025 MyHotel. All Rights Reserved.
</footer>

</body>
</html>

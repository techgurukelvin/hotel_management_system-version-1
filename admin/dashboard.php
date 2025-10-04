<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["username"]) || $_SESSION["username"] == "") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all bookings for this user
$stmt = $conn->prepare("
    SELECT b.*, r.room_number, r.room_type, r.image, r.price_per_night
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | MyHotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php">🏨 MyHotel</a>
    <div class="d-flex">
      <a href="book_room.php" class="btn btn-light me-2">➕ Book Room</a>
      <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">
    <h2 class="mb-4 text-center text-primary fw-bold">📅 My Bookings</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive shadow-lg rounded">
            <table class="table table-hover align-middle bg-white">
                <thead class="table-primary">
                    <tr>
                        <th>Image</th>
                        <th>Room Number</th>
                        <th>Room Type</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Price (Ksh)</th>
                        <th>Status</th>
                        <th>Booked On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><img src="../assets/uploads/<?php echo htmlspecialchars($row['image']); ?>" width="80" class="rounded"></td>
                            <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['check_in']); ?></td>
                            <td><?php echo htmlspecialchars($row['check_out']); ?></td>
                            <td><strong><?php echo number_format($row['total_price']); ?></strong></td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif ($row['status'] == 'Approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($row['status'] == 'Cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Unknown</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center shadow-sm">
            You have not booked any rooms yet.<br>
            <a href="../index.php" class="btn btn-primary mt-3">Browse Rooms</a>
        </div>
    <?php endif; ?>
</div>

<footer class="text-center py-3 text-muted border-top">
    © 2025 MyHotel. All Rights Reserved.
</footer>

</body>
</html>

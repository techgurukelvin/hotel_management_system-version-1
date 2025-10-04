<?php
session_start();
require_once "../config.php";

// Redirect if not logged in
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
    <style>
        body { background: #f4f6f9; }
        .table-hover tbody tr:hover { background-color: #e9f2ff; }
        .payment-btn img { height: 30px; margin-right: 8px; }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center text-primary fw-bold">📅 My Bookings</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive shadow-lg rounded bg-white p-3">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Image</th>
                        <th>Room Number</th>
                        <th>Room Type</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Price (Ksh)</th>
                        <th>Status</th>
                        <th>Payment</th>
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
                                <?php 
                                switch ($row['status']) {
                                    case 'Pending':
                                        echo '<span class="badge bg-warning text-dark">Pending</span>';
                                        break;
                                    case 'Approved':
                                        echo '<span class="badge bg-success">Approved</span>';
                                        break;
                                    case 'Cancelled':
                                        echo '<span class="badge bg-danger">Cancelled</span>';
                                        break;
                                    case 'CheckedIn':
                                        echo '<span class="badge bg-info text-dark">Checked In</span>';
                                        break;
                                    case 'CheckedOut':
                                        echo '<span class="badge bg-secondary">Checked Out</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-secondary">Unknown</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <div class="d-flex flex-column payment-btn">
                                        <a href="mpesa_payment.php?booking_id=<?php echo $row['id']; ?>" class="btn btn-outline-success mb-2">
                                            <img src="../assets/images/mpesa-logo.png" alt="M-Pesa"> Pay with M-Pesa
                                        </a>
                                        <a href="paypal_payment.php?booking_id=<?php echo $row['id']; ?>" class="btn btn-outline-primary">
                                            <img src="../assets/images/paypal-logo.png" alt="PayPal"> Pay with PayPal
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span class="text-success fw-bold">Paid</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center mt-4">
            <a href="rooms.php" class="btn btn-primary btn-lg">Browse More Rooms</a>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center shadow-sm">
            You have not booked any rooms yet.<br>
            <a href="rooms.php" class="btn btn-primary mt-3">Browse Rooms</a>
        </div>
    <?php endif; ?>
</div>

<footer class="text-center py-3 text-muted border-top">
    © 2025 MyHotel. All Rights Reserved.
</footer>

</body>
</html>

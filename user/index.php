<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
require_once '../config/config.php';

$database = new Database();
$pdo = $database->getConnection();

$userId = $_SESSION['user_id'];

// Count stats
$stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmtTotal->execute([$userId]);
$totalBookings = $stmtTotal->fetchColumn();

$stmtApproved = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'approved'");
$stmtApproved->execute([$userId]);
$approvedBookings = $stmtApproved->fetchColumn();

$stmtPending = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'pending'");
$stmtPending->execute([$userId]);
$pendingBookings = $stmtPending->fetchColumn();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">User Dashboard</h2>
    <p class="text-muted">Quick overview of your hall bookings.</p>

    <div class="row">
        <div class="col-md-4 mt-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Bookings</h5>
                    <p class="display-6"><?php echo (int)$totalBookings; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title">Approved</h5>
                    <p class="display-6 text-success"><?php echo (int)$approvedBookings; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h5 class="card-title">Pending</h5>
                    <p class="display-6 text-warning"><?php echo (int)$pendingBookings; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="book.php" class="btn btn-primary">Book a Hall</a>
        <a href="history.php" class="btn btn-outline-secondary">View Booking History</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

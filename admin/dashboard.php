<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
require_once '../config/config.php';

$database = new Database();
$pdo = $database->getConnection();

// Stats
$totalHalls = $pdo->query("SELECT COUNT(*) FROM halls")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">Admin Dashboard</h2>
    <p class="text-muted">Summary of halls, users and bookings.[web:52]</p>

    <div class="row">
        <div class="col-md-3 mt-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h6>Halls</h6>
                    <p class="display-6"><?php echo (int)$totalHalls; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card border-secondary">
                <div class="card-body text-center">
                    <h6>Users</h6>
                    <p class="display-6"><?php echo (int)$totalUsers; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h6>Total Bookings</h6>
                    <p class="display-6"><?php echo (int)$totalBookings; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h6>Pending</h6>
                    <p class="display-6 text-warning"><?php echo (int)$pendingBookings; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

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

$halls = $pdo->query("SELECT * FROM halls WHERE status = 'active' ORDER BY name ASC")
             ->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">Available Halls</h2>
    <p class="text-muted">View details of all halls before making a booking.[web:52]</p>

    <div class="row">
        <?php foreach ($halls as $hall): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?php echo htmlspecialchars($hall['name']); ?>
                        </h5>
                        <p class="card-text mb-1">
                            <strong>Capacity:</strong> <?php echo (int)$hall['capacity']; ?> seats
                        </p>
                        <p class="card-text">
                            <strong>Facilities:</strong><br>
                            <?php echo nl2br(htmlspecialchars($hall['facilities'])); ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white text-end">
                        <a href="book.php?hall_id=<?php echo $hall['id']; ?>" class="btn btn-sm btn-primary">
                            Book this Hall
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($halls)): ?>
            <div class="col-12">
                <div class="alert alert-info">No active halls available right now.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

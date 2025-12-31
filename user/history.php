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

$sql = "SELECT b.*, h.name AS hall_name
        FROM bookings b
        JOIN halls h ON b.hall_id = h.id
        WHERE b.user_id = :user_id
        ORDER BY b.booking_date DESC, b.start_time DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $userId]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">My Booking History</h2>
    <p class="text-muted">View all your past and upcoming hall booking requests and their status.[web:53]</p>

    <div class="table-responsive mt-3">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Hall</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Admin Remarks</th>
                    <th>Requested On</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $i => $b): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($b['hall_name']); ?></td>
                            <td><?php echo htmlspecialchars($b['event_name']); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($b['booking_date'])); ?></td>
                            <td><?php echo htmlspecialchars(substr($b['start_time'], 0, 5)) . ' - ' . htmlspecialchars(substr($b['end_time'], 0, 5)); ?></td>
                            <td>
                                <?php
                                $badgeClass = match ($b['status']) {
                                    'approved' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    default => 'bg-warning text-dark',
                                };
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>">
                                    <?php echo ucfirst($b['status']); ?>
                                </span>
                            </td>
                            <td><?php echo nl2br(htmlspecialchars($b['admin_remarks'] ?? '')); ?></td>
                            <td><?php echo date('d-m-Y H:i', strtotime($b['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No bookings found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

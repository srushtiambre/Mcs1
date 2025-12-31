<?php
// admin/reports.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
require_once '../config/config.php';

$database = new Database();
$pdo = $database->getConnection();

$today     = date('Y-m-d');
$thisMonth = date('Y-m');

// Filters
$day = $_GET['day'] ?? $today;
$month = $_GET['month'] ?? $thisMonth;

// Daily bookings
$stmtDay = $pdo->prepare(
    "SELECT b.*, h.name AS hall_name, u.username
     FROM bookings b
     JOIN halls h ON b.hall_id = h.id
     JOIN users u ON b.user_id = u.id
     WHERE b.booking_date = :day
     ORDER BY b.start_time"
);
$stmtDay->execute([':day' => $day]);
$dailyBookings = $stmtDay->fetchAll(PDO::FETCH_ASSOC);

// Monthly counts per hall
$stmtMonthHall = $pdo->prepare(
    "SELECT h.name AS hall_name, COUNT(*) AS total
     FROM bookings b
     JOIN halls h ON b.hall_id = h.id
     WHERE DATE_FORMAT(b.booking_date, '%Y-%m') = :month
     GROUP BY h.id
     ORDER BY total DESC"
);
$stmtMonthHall->execute([':month' => $month]);
$hallUsage = $stmtMonthHall->fetchAll(PDO::FETCH_ASSOC);

// Monthly counts per user
$stmtMonthUser = $pdo->prepare(
    "SELECT u.username, u.department, COUNT(*) AS total
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     WHERE DATE_FORMAT(b.booking_date, '%Y-%m') = :month
     GROUP BY u.id
     ORDER BY total DESC"
);
$stmtMonthUser->execute([':month' => $month]);
$userUsage = $stmtMonthUser->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">Reports</h2>
    <p class="text-muted">Daily bookings, monthly hall-wise usage, and user-wise booking history.[web:3][web:59]</p>

    <!-- Daily bookings -->
    <div class="card mb-4">
        <div class="card-header">
            Daily Bookings
            <form class="float-end" method="GET">
                <input type="date" name="day" value="<?php echo htmlspecialchars($day); ?>">
                <input type="hidden" name="month" value="<?php echo htmlspecialchars($month); ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">Go</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Hall</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($dailyBookings): ?>
                        <?php foreach ($dailyBookings as $i => $b): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars($b['hall_name']); ?></td>
                                <td><?php echo htmlspecialchars($b['username']); ?></td>
                                <td><?php echo htmlspecialchars($b['event_name']); ?></td>
                                <td><?php echo substr($b['start_time'], 0, 5) . ' - ' . substr($b['end_time'], 0, 5); ?></td>
                                <td><?php echo ucfirst($b['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted">No bookings on this day.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Monthly hall-wise usage -->
    <div class="card mb-4">
        <div class="card-header">
            Monthly Hall-wise Usage
            <form class="float-end" method="GET">
                <input type="month" name="month" value="<?php echo htmlspecialchars($month); ?>">
                <input type="hidden" name="day" value="<?php echo htmlspecialchars($day); ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">Go</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead>
                    <tr>
                        <th>Hall</th>
                        <th>Total Bookings</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($hallUsage): ?>
                        <?php foreach ($hallUsage as $h): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($h['hall_name']); ?></td>
                                <td><?php echo (int)$h['total']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" class="text-center text-muted">No bookings in this month.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Monthly user-wise history -->
    <div class="card mb-4">
        <div class="card-header">
            Monthly User-wise Bookings
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead>
                    <tr>
                        <th>User</th>
                        <th>Department</th>
                        <th>Total Bookings</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($userUsage): ?>
                        <?php foreach ($userUsage as $u): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($u['username']); ?></td>
                                <td><?php echo htmlspecialchars($u['department'] ?? ''); ?></td>
                                <td><?php echo (int)$u['total']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center text-muted">No data for this month.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

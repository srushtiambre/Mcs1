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

// Fetch halls for dropdown
$halls = $pdo->query("SELECT * FROM halls WHERE status = 'active' ORDER BY name ASC")
             ->fetchAll(PDO::FETCH_ASSOC);

$availabilityChecked = false;
$isAvailable = false;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hall_id = (int)($_POST['hall_id'] ?? 0);
    $date = $_POST['booking_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';

    if ($hall_id && $date && $start_time && $end_time) {
        if (strtotime($start_time) >= strtotime($end_time)) {
            $availabilityChecked = true;
            $isAvailable = false;
            $message = 'End time must be after start time.';
        } else {
            $sql = "SELECT COUNT(*) FROM bookings
                    WHERE hall_id = :hall_id
                      AND booking_date = :booking_date
                      AND status = 'approved'
                      AND (
                            (start_time < :end_time AND end_time > :start_time)
                          )";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':hall_id'      => $hall_id,
                ':booking_date' => $date,
                ':start_time'   => $start_time,
                ':end_time'     => $end_time
            ]);

            $count = $stmt->fetchColumn();
            $availabilityChecked = true;

            if ($count == 0) {
                $isAvailable = true;
                $message = 'Hall is available for the selected date and time.';
            } else {
                $isAvailable = false;
                $message = 'Hall is NOT available for the selected date and time.';
            }
        }
    } else {
        $availabilityChecked = true;
        $isAvailable = false;
        $message = 'Please fill all fields.';
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">Check Hall Availability</h2>
    <p class="text-muted">Check if a hall is free for a particular date and time slot before booking.[web:52]</p>

    <?php if ($availabilityChecked): ?>
        <div class="alert <?php echo $isAvailable ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-3 shadow-sm mb-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Hall</label>
                <select name="hall_id" class="form-select" required>
                    <option value="">Select Hall</option>
                    <?php foreach ($halls as $hall): ?>
                        <option value="<?php echo $hall['id']; ?>"
                            <?php echo (isset($hall_id) && $hall_id == $hall['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($hall['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="booking_date" class="form-control"
                       required value="<?php echo htmlspecialchars($date ?? ''); ?>">
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control"
                       required value="<?php echo htmlspecialchars($start_time ?? ''); ?>">
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control"
                       required value="<?php echo htmlspecialchars($end_time ?? ''); ?>">
            </div>
            <div class="col-md-1 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Check</button>
            </div>
        </div>
    </form>

    <a href="book.php" class="btn btn-outline-success">Go to Booking Page</a>
</div>

<?php include '../includes/footer.php'; ?>

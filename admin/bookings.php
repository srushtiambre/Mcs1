<?php
// admin/bookings.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
require_once '../config/config.php';

$database = new Database();
$pdo = $database->getConnection();

$success = '';
$error = '';

// Handle approve / reject POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $bookingId = (int)$_POST['booking_id'];
    $action    = $_POST['action']; // 'approve' or 'reject'
    $remarks   = trim($_POST['remarks'] ?? '');

    if (!in_array($action, ['approve', 'reject'], true)) {
        $error = 'Invalid action.';
    } else {
        $status = $action === 'approve' ? 'approved' : 'rejected';

        $stmt = $pdo->prepare(
            "UPDATE bookings 
             SET status = :status, admin_remarks = :remarks 
             WHERE id = :id"
        );
        if ($stmt->execute([
            ':status'  => $status,
            ':remarks' => $remarks,
            ':id'      => $bookingId
        ])) {
            $success = "Booking #{$bookingId} has been " . ucfirst($status) . '.';
        } else {
            $error = 'Update failed. Please try again.';
        }
    }
}

// Fetch bookings with user and hall names
$sql = "SELECT b.*, u.username, u.department, h.name AS hall_name
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN halls h ON b.hall_id = h.id
        ORDER BY b.booking_date DESC, b.start_time DESC, b.created_at DESC";
$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">Manage Booking Requests</h2>
    <p class="text-muted">
        View all hall booking requests and approve or reject them with remarks.[web:3][web:57]
    </p>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive mt-3">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Hall</th>
                    <th>Event</th>
                    <th>User / Dept</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th>Requested On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $i => $b): ?>
                    <tr>
                        <td><?php echo $b['id']; ?></td>
                        <td><?php echo htmlspecialchars($b['hall_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['event_name']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($b['username']); ?><br>
                            <small class="text-muted">
                                <?php echo htmlspecialchars($b['department'] ?? ''); ?>
                            </small>
                        </td>
                        <td><?php echo date('d-m-Y', strtotime($b['booking_date'])); ?></td>
                        <td>
                            <?php
                            echo htmlspecialchars(substr($b['start_time'], 0, 5))
                                 . ' - ' .
                                 htmlspecialchars(substr($b['end_time'], 0, 5));
                            ?>
                        </td>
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
                        <td style="max-width: 200px;">
                            <small><?php echo nl2br(htmlspecialchars($b['admin_remarks'] ?? '')); ?></small>
                        </td>
                        <td><?php echo date('d-m-Y H:i', strtotime($b['created_at'])); ?></td>
                        <td>
                            <?php if ($b['status'] === 'pending'): ?>
                                <!-- Action buttons trigger modals -->
                                <button class="btn btn-sm btn-success mb-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#approveModal<?php echo $b['id']; ?>">
                                    Approve
                                </button>
                                <button class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectModal<?php echo $b['id']; ?>">
                                    Reject
                                </button>
                            <?php else: ?>
                                <small class="text-muted">No action</small>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- Approve Modal -->
                    <div class="modal fade" id="approveModal<?php echo $b['id']; ?>" tabindex="-1"
                         aria-labelledby="approveModalLabel<?php echo $b['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="approveModalLabel<?php echo $b['id']; ?>">
                                            Approve Booking #<?php echo $b['id']; ?>
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>
                                            Approving booking for
                                            <strong><?php echo htmlspecialchars($b['hall_name']); ?></strong>
                                            on <strong><?php echo date('d-m-Y', strtotime($b['booking_date'])); ?></strong>
                                            (<?php echo htmlspecialchars(substr($b['start_time'], 0, 5)) . ' - ' . htmlspecialchars(substr($b['end_time'], 0, 5)); ?>).
                                        </p>
                                        <div class="mb-3">
                                            <label class="form-label">Remarks (optional)</label>
                                            <textarea name="remarks" class="form-control" rows="3"
                                                      placeholder="Remarks to user about this approval"><?php
                                                echo htmlspecialchars($b['admin_remarks'] ?? '');
                                            ?></textarea>
                                        </div>
                                        <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                        <input type="hidden" name="action" value="approve">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-success">Confirm Approve</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal<?php echo $b['id']; ?>" tabindex="-1"
                         aria-labelledby="rejectModalLabel<?php echo $b['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="rejectModalLabel<?php echo $b['id']; ?>">
                                            Reject Booking #<?php echo $b['id']; ?>
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>
                                            Rejecting booking for
                                            <strong><?php echo htmlspecialchars($b['hall_name']); ?></strong>
                                            on <strong><?php echo date('d-m-Y', strtotime($b['booking_date'])); ?></strong>
                                            (<?php echo htmlspecialchars(substr($b['start_time'], 0, 5)) . ' - ' . htmlspecialchars(substr($b['end_time'], 0, 5)); ?>).
                                        </p>
                                        <div class="mb-3">
                                            <label class="form-label">Remarks (reason for rejection) *</label>
                                            <textarea name="remarks" class="form-control" rows="3"
                                                      placeholder="Explain why this booking is rejected" required><?php
                                                echo htmlspecialchars($b['admin_remarks'] ?? '');
                                            ?></textarea>
                                        </div>
                                        <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                        <input type="hidden" name="action" value="reject">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Confirm Reject</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center text-muted">
                        No booking records found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

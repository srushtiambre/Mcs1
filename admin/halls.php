<?php
// admin/halls.php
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

// Create / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = (int)($_POST['id'] ?? 0);
    $name       = trim($_POST['name'] ?? '');
    $capacity   = (int)($_POST['capacity'] ?? 0);
    $facilities = trim($_POST['facilities'] ?? '');
    $status     = $_POST['status'] ?? 'active';

    if ($name === '' || $capacity <= 0) {
        $error = 'Name and capacity are required.';
    } else {
        if ($id > 0) {
            // update
            $stmt = $pdo->prepare(
                "UPDATE halls SET name = ?, capacity = ?, facilities = ?, status = ? WHERE id = ?"
            );
            if ($stmt->execute([$name, $capacity, $facilities, $status, $id])) {
                $success = 'Hall updated successfully.';
            } else {
                $error = 'Update failed.';
            }
        } else {
            // insert
            $stmt = $pdo->prepare(
                "INSERT INTO halls (name, capacity, facilities, status) VALUES (?, ?, ?, ?)"
            );
            if ($stmt->execute([$name, $capacity, $facilities, $status])) {
                $success = 'Hall added successfully.';
            } else {
                $error = 'Insert failed.';
            }
        }
    }
}

// Delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM halls WHERE id = ?");
    if ($stmt->execute([$delId])) {
        $success = 'Hall deleted successfully.';
    } else {
        $error = 'Delete failed.';
    }
}

$halls = $pdo->query("SELECT * FROM halls ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mt-4">Manage Halls</h2>
    <p class="text-muted">Add, edit or remove college halls.[web:52]</p>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">Add / Edit Hall</div>
        <div class="card-body">
            <form method="POST" id="hallForm">
                <input type="hidden" name="id" id="hall_id">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="hall_name" class="form-control" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" id="hall_capacity" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="hall_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Facilities</label>
                        <textarea name="facilities" id="hall_facilities" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Save Hall</button>
                <button type="button" class="btn btn-secondary" onclick="resetForm()">Clear</button>
            </form>
        </div>
    </div>

    <h5>Existing Halls</h5>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Facilities</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($halls): ?>
                <?php foreach ($halls as $h): ?>
                    <tr>
                        <td><?php echo $h['id']; ?></td>
                        <td><?php echo htmlspecialchars($h['name']); ?></td>
                        <td><?php echo (int)$h['capacity']; ?></td>
                        <td>
                            <span class="badge <?php echo $h['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                <?php echo ucfirst($h['status']); ?>
                            </span>
                        </td>
                        <td style="max-width: 250px;"><?php echo nl2br(htmlspecialchars($h['facilities'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"
                                    onclick='editHall(<?php echo json_encode($h); ?>)'>
                                Edit
                            </button>
                            <a href="?delete=<?php echo $h['id']; ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this hall?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center text-muted">No halls found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function editHall(h) {
    document.getElementById('hall_id').value = h.id;
    document.getElementById('hall_name').value = h.name;
    document.getElementById('hall_capacity').value = h.capacity;
    document.getElementById('hall_status').value = h.status;
    document.getElementById('hall_facilities').value = h.facilities;
}
function resetForm() {
    document.getElementById('hallForm').reset();
    document.getElementById('hall_id').value = '';
}
</script>

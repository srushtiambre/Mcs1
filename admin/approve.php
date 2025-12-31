<?php
// admin/approve.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

$id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if ($id <= 0 || !in_array($action, ['approve', 'reject'], true)) {
    header("Location: bookings.php");
    exit;
}

$status = $action === 'approve' ? 'approved' : 'rejected';

$stmt = $pdo->prepare("UPDATE bookings SET status = :status WHERE id = :id");
$stmt->execute([':status' => $status, ':id' => $id]);

header("Location: bookings.php");
exit;

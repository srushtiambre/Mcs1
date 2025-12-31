<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$pdo = $database->getConnection();

if ($_POST) {
    $hall_id = $_POST['hall_id'];
    $event_name = $_POST['event_name'];
    $date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    // Validate times
    if (strtotime($start_time) >= strtotime($end_time)) {
        $error = "End time must be after start time";
    } else {
        // Check availability [web:15]
        if (checkAvailability($pdo, $hall_id, $date, $start_time, $end_time)) {
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, hall_id, event_name, booking_date, start_time, end_time) 
                                 VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $hall_id, $event_name, $date, $start_time, $end_time])) {
                $success = "Booking request submitted successfully!";
            } else {
                $error = "Booking failed. Please try again.";
            }
        } else {
            $error = "Hall not available for selected time slot.";
        }
    }
}

// Fetch halls
$halls = $pdo->query("SELECT * FROM halls WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Hall</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container mt-4">
        <h2>Book a Hall</h2>
        <?php if(isset($success)): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if(isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Hall</label>
                        <select name="hall_id" class="form-control" required onchange="checkAvailability()">
                            <option value="">Select Hall</option>
                            <?php foreach($halls as $hall): ?>
                                <option value="<?php echo $hall['id']; ?>"><?php echo $hall['name']; ?> (<?php echo $hall['capacity']; ?> seats)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Event Name</label>
                        <input type="text" name="event_name" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Date</label>
                        <input type="date" name="booking_date" id="booking_date" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Start Time</label>
                        <input type="time" name="start_time" id="start_time" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>End Time</label>
                        <input type="time" name="end_time" id="end_time" class="form-control" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Submit Booking Request</button>
        </form>
    </div>
    <script>
    function checkAvailability() {
        // AJAX call for real-time availability check
        console.log('Checking availability...');
    }
    </script>
</body>
</html>

<?php
function checkAvailability($pdo, $hall_id, $date, $start_time, $end_time) {
    $sql = "SELECT id FROM bookings 
            WHERE hall_id = ? 
            AND booking_date = ? 
            AND status = 'approved'
            AND (
                (start_time < ? AND end_time > ?) OR 
                (start_time < ? AND end_time > ?) OR
                (start_time >= ? AND end_time <= ?)
            )";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hall_id, $date, $end_time, $start_time, $end_time, $start_time, $start_time, $end_time]);
    return $stmt->rowCount() == 0;
}

function getUserRole($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}
?>

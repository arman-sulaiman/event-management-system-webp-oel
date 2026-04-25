<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'participant') {
    header('Location: ../auth/login.php');
    exit();
}

$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$participant_id = $_SESSION['user_id'];

if ($event_id > 0) {
    $event_stmt = $conn->prepare('SELECT capacity, (SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = "registered") AS registered_count FROM events WHERE id = ?');
    $event_stmt->bind_param('ii', $event_id, $event_id);
    $event_stmt->execute();
    $event = $event_stmt->get_result()->fetch_assoc();

    if ($event) {
        $check = $conn->prepare('SELECT id, status FROM registrations WHERE event_id = ? AND participant_id = ?');
        $check->bind_param('ii', $event_id, $participant_id);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc();

        if ($existing) {
            if ($existing['status'] === 'cancelled' && (int)$event['registered_count'] < (int)$event['capacity']) {
                $update = $conn->prepare('UPDATE registrations SET status = "registered", registered_at = CURRENT_TIMESTAMP WHERE id = ?');
                $update->bind_param('i', $existing['id']);
                $update->execute();
            }
        } elseif ((int)$event['registered_count'] < (int)$event['capacity']) {
            $stmt = $conn->prepare('INSERT INTO registrations (event_id, participant_id, status) VALUES (?, ?, "registered")');
            $stmt->bind_param('ii', $event_id, $participant_id);
            $stmt->execute();
        }
    }
}

header('Location: my_registrations.php');
exit();

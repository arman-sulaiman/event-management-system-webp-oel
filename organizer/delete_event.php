<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'organizer') {
    header('Location: ../auth/login.php');
    exit();
}

$organizer_id = $_SESSION['user_id'];
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($event_id > 0) {
    $stmt = $conn->prepare('DELETE FROM events WHERE id = ? AND organizer_id = ?');
    $stmt->bind_param('ii', $event_id, $organizer_id);
    $stmt->execute();
}

header('Location: my_events.php');
exit();

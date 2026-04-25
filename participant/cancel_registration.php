<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'participant') {
    header('Location: ../auth/login.php');
    exit();
}

$registration_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$participant_id = $_SESSION['user_id'];

if ($registration_id > 0) {
    $stmt = $conn->prepare('UPDATE registrations SET status = "cancelled" WHERE id = ? AND participant_id = ?');
    $stmt->bind_param('ii', $registration_id, $participant_id);
    $stmt->execute();
}

header('Location: my_registrations.php');
exit();

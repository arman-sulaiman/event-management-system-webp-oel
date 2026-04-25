<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'organizer') {
    header('Location: ../auth/login.php');
    exit();
}

$organizer_id = $_SESSION['user_id'];
$event_count = 0;
$registration_count = 0;

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM events WHERE organizer_id = ?');
$stmt->bind_param('i', $organizer_id);
$stmt->execute();
$event_count = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$stmt2 = $conn->prepare('SELECT COUNT(*) AS total FROM registrations r JOIN events e ON r.event_id = e.id WHERE e.organizer_id = ? AND r.status = "registered"');
$stmt2->bind_param('i', $organizer_id);
$stmt2->execute();
$registration_count = $stmt2->get_result()->fetch_assoc()['total'] ?? 0;

$base_path = '../';
$page_title = 'Organizer Dashboard';
include '../includes/header.php';
?>
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-soft"><div class="card-body"><h4>Total Events</h4><h2><?php echo (int)$event_count; ?></h2></div></div>
    </div>
    <div class="col-md-6">
        <div class="card card-soft"><div class="card-body"><h4>Total Active Registrations</h4><h2><?php echo (int)$registration_count; ?></h2></div></div>
    </div>
</div>
<div class="card card-soft">
    <div class="card-body">
        <h2 class="mb-3">Organizer Panel</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="create_event.php" class="btn btn-primary">Create Event</a>
            <a href="my_events.php" class="btn btn-outline-primary">My Events</a>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

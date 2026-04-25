<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'participant') {
    header('Location: ../auth/login.php');
    exit();
}

$participant_id = $_SESSION['user_id'];
$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM registrations WHERE participant_id = ? AND status = "registered"');
$stmt->bind_param('i', $participant_id);
$stmt->execute();
$registration_count = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$base_path = '../';
$page_title = 'Participant Dashboard';
include '../includes/header.php';
?>
<div class="row g-4 mb-4">
    <div class="col-md-12">
        <div class="card card-soft"><div class="card-body"><h4>My Active Registrations</h4><h2><?php echo (int)$registration_count; ?></h2></div></div>
    </div>
</div>
<div class="card card-soft">
    <div class="card-body">
        <h2 class="mb-3">Participant Panel</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="events.php" class="btn btn-primary">Browse Events</a>
            <a href="my_registrations.php" class="btn btn-outline-primary">My Registrations</a>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

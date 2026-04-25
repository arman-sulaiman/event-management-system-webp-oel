<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'organizer') {
    header('Location: ../auth/login.php');
    exit();
}

$organizer_id = $_SESSION['user_id'];
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($event_id <= 0) {
    header('Location: my_events.php');
    exit();
}

$event_stmt = $conn->prepare('SELECT * FROM events WHERE id = ? AND organizer_id = ?');
$event_stmt->bind_param('ii', $event_id, $organizer_id);
$event_stmt->execute();
$event = $event_stmt->get_result()->fetch_assoc();

if (!$event) {
    header('Location: my_events.php');
    exit();
}

$reg_stmt = $conn->prepare('SELECT r.id, r.status, r.registered_at, u.name, u.email FROM registrations r JOIN users u ON r.participant_id = u.id WHERE r.event_id = ? ORDER BY r.registered_at DESC');
$reg_stmt->bind_param('i', $event_id);
$reg_stmt->execute();
$registrations = $reg_stmt->get_result();

$base_path = '../';
$page_title = 'Event Registrations';
include '../includes/header.php';
?>
<div class="card card-soft mb-4">
    <div class="card-body p-4">
        <h2 class="mb-2">Registrations for: <?php echo htmlspecialchars($event['title']); ?></h2>
        <p class="mb-1"><strong>Type:</strong> <?php echo htmlspecialchars($event['event_type']); ?></p>
        <p class="mb-1"><strong>Date:</strong> <?php echo htmlspecialchars($event['event_date']); ?> at <?php echo htmlspecialchars(substr($event['event_time'], 0, 5)); ?></p>
        <p class="mb-0"><strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Participant List</h3>
            <a href="my_events.php" class="btn btn-secondary">Back</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Registration Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($registrations->num_rows > 0): ?>
                        <?php $sl = 1; while ($row = $registrations->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $sl++; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <?php if ($row['status'] === 'registered'): ?>
                                        <span class="badge text-bg-success badge-soft">Registered</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary badge-soft">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['registered_at']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No registrations found for this event.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'participant') {
    header('Location: ../auth/login.php');
    exit();
}

$participant_id = $_SESSION['user_id'];
$sql = 'SELECT r.id, r.status, r.event_id, e.title, e.event_type, e.event_date, e.event_time, e.location
        FROM registrations r
        JOIN events e ON r.event_id = e.id
        WHERE r.participant_id = ?
        ORDER BY r.registered_at DESC';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $participant_id);
$stmt->execute();
$result = $stmt->get_result();

$base_path = '../';
$page_title = 'My Registrations';
include '../includes/header.php';
?>
<div class="card card-soft">
    <div class="card-body p-4">
        <h2 class="mb-3">My Registrations</h2>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Event</th>
                        <th>Type</th>
                        
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                            <td><?php echo htmlspecialchars(substr($row['event_time'], 0, 5)); ?></td>
                            <td><?php echo htmlspecialchars($row['location']); ?></td>
                            <td>
                                <?php if ($row['status'] === 'registered'): ?>
                                    <span class="badge text-bg-success">Registered</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Cancelled</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'registered'): ?>
                                    <a href="cancel_registration.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this registration?');">Cancel</a>
                                <?php else: ?>
                                    <a href="register_event.php?id=<?php echo (int)$row['event_id']; ?>" class="btn btn-success btn-sm">Register Again</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No registrations found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

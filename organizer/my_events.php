<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'organizer') {
    header('Location: ../auth/login.php');
    exit();
}

$organizer_id = $_SESSION['user_id'];
$stmt = $conn->prepare('SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = "registered") AS registered_count FROM events e WHERE organizer_id = ? ORDER BY event_date ASC, event_time ASC');
$stmt->bind_param('i', $organizer_id);
$stmt->execute();
$result = $stmt->get_result();

$base_path = '../';
$page_title = 'My Events';
include '../includes/header.php';
?>
<div class="card card-soft">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">My Events</h2>
            <a href="create_event.php" class="btn btn-primary">Create New Event</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Seats</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_time']); ?></td>
                            <td><?php echo htmlspecialchars($row['location']); ?></td>
                            <td><?php echo (int)$row['registered_count']; ?> / <?php echo (int)$row['capacity']; ?></td>
                            <td>
                                <a href="edit_event.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_event.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                                <a href="event_registrations.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-info btn-sm">Registrations</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No events found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'participant') {
    header('Location: ../auth/login.php');
    exit();
}

$sql = 'SELECT e.*, u.name AS organizer_name,
        (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = "registered") AS registered_count
        FROM events e
        JOIN users u ON e.organizer_id = u.id
        ORDER BY e.event_date ASC, e.event_time ASC';
$result = $conn->query($sql);

$base_path = '../';
$page_title = 'Available Events';
include '../includes/header.php';
?>
<div class="row g-4">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-soft h-100">
                    <div class="card-body d-flex flex-column">
                        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="text-muted mb-2"><?php echo htmlspecialchars($row['event_type']); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        <ul class="list-unstyled small">
                            <li><strong>Date:</strong> <?php echo htmlspecialchars($row['event_date']); ?></li>
                            <li><strong>Time:</strong> <?php echo htmlspecialchars(substr($row['event_time'], 0, 5)); ?></li>
                            <li><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></li>
                            <li><strong>Organizer:</strong> <?php echo htmlspecialchars($row['organizer_name']); ?></li>
                            <li><strong>Seats:</strong> <?php echo (int)$row['registered_count']; ?> / <?php echo (int)$row['capacity']; ?></li>
                        </ul>
                        <div class="mt-auto">
                            <a href="register_event.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-success w-100">Register</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12"><div class="alert alert-info">No events available right now.</div></div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

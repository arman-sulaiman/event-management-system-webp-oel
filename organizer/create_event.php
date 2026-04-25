<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'organizer') {
    header('Location: ../auth/login.php');
    exit();
}

$message = '';
$message_type = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $organizer_id = $_SESSION['user_id'];
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_type = trim($_POST['event_type'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);

    if ($title === '' || $description === '' || $event_type === '' || $event_date === '' || $event_time === '' || $location === '' || $capacity <= 0) {
        $message = 'Please fill all fields properly.';
    } else {
        $stmt = $conn->prepare('INSERT INTO events (organizer_id, title, description, event_type, event_date, event_time, location, capacity) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssssi', $organizer_id, $title, $description, $event_type, $event_date, $event_time, $location, $capacity);
        if ($stmt->execute()) {
            $message = 'Event created successfully.';
            $message_type = 'success';
        } else {
            $message = 'Failed to create event.';
        }
    }
}

$base_path = '../';
$page_title = 'Create Event';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-soft">
            <div class="card-body p-4">
                <h2 class="mb-4">Create Event</h2>
                <?php if ($message !== ''): ?>
                    <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Event Type</label><select name="event_type" class="form-select" required><option value="">Select type</option><option>Seminar</option><option>Workshop</option><option>Meeting</option></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" min="1" required></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Date</label><input type="date" name="event_date" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Time</label><input type="time" name="event_time" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Location</label><input type="text" name="location" class="form-control" required></div>
                    <button type="submit" class="btn btn-primary">Create Event</button>
                    <a href="dashboard.php" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

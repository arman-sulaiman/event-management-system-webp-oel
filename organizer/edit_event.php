<?php
include '../includes/auth_check.php';
include '../config/db.php';
if ($_SESSION['role'] !== 'organizer') {
    header('Location: ../auth/login.php');
    exit();
}

$organizer_id = $_SESSION['user_id'];
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';
$message_type = 'danger';

if ($event_id <= 0) {
    header('Location: my_events.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM events WHERE id = ? AND organizer_id = ?');
$stmt->bind_param('ii', $event_id, $organizer_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    header('Location: my_events.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $update = $conn->prepare('UPDATE events SET title = ?, description = ?, event_type = ?, event_date = ?, event_time = ?, location = ?, capacity = ? WHERE id = ? AND organizer_id = ?');
        $update->bind_param('ssssssiii', $title, $description, $event_type, $event_date, $event_time, $location, $capacity, $event_id, $organizer_id);
        if ($update->execute()) {
            $message = 'Event updated successfully.';
            $message_type = 'success';
            $stmt = $conn->prepare('SELECT * FROM events WHERE id = ? AND organizer_id = ?');
            $stmt->bind_param('ii', $event_id, $organizer_id);
            $stmt->execute();
            $event = $stmt->get_result()->fetch_assoc();
        } else {
            $message = 'Failed to update event.';
        }
    }
}

$base_path = '../';
$page_title = 'Edit Event';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-soft">
            <div class="card-body p-4">
                <h2 class="mb-4">Edit Event</h2>
                <?php if ($message !== ''): ?>
                    <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($event['description']); ?></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Event Type</label><select name="event_type" class="form-select" required>
                            <option value="">Select type</option>
                            <option value="Seminar" <?php echo $event['event_type'] === 'Seminar' ? 'selected' : ''; ?>>Seminar</option>
                            <option value="Workshop" <?php echo $event['event_type'] === 'Workshop' ? 'selected' : ''; ?>>Workshop</option>
                            <option value="Meeting" <?php echo $event['event_type'] === 'Meeting' ? 'selected' : ''; ?>>Meeting</option>
                        </select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" min="1" value="<?php echo (int)$event['capacity']; ?>" required></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Date</label><input type="date" name="event_date" class="form-control" value="<?php echo htmlspecialchars($event['event_date']); ?>" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Time</label><input type="time" name="event_time" class="form-control" value="<?php echo htmlspecialchars(substr($event['event_time'], 0, 5)); ?>" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Location</label><input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($event['location']); ?>" required></div>
                    <button type="submit" class="btn btn-success">Update Event</button>
                    <a href="my_events.php" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

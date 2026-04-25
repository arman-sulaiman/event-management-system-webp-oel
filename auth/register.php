<?php
include '../config/db.php';
session_start();
$message = '';
$message_type = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plain_password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($name === '' || $email === '' || $plain_password === '' || $role === '') {
        $message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } elseif (!in_array($role, ['organizer', 'participant'], true)) {
        $message = 'Invalid role selected.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $check->bind_param('s', $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = 'Email already exists.';
        } else {
            $password = password_hash($plain_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $name, $email, $password, $role);
            if ($stmt->execute()) {
                $message = 'Registration successful. You can login now.';
                $message_type = 'success';
            } else {
                $message = 'Something went wrong. Please try again.';
            }
        }
    }
}

$base_path = '../';
$page_title = 'Register';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-soft">
            <div class="card-body p-4">
                <h2 class="mb-4">User Registration</h2>
                <?php if ($message !== ''): ?>
                    <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select role</option>
                            <option value="organizer">Organizer</option>
                            <option value="participant">Participant</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

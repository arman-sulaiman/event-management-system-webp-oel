<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Event Management System'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">Event Management System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item me-lg-3">
                        <span class="navbar-text text-white">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    </li>
                    <?php if ($_SESSION['role'] === 'organizer'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>organizer/dashboard.php">Organizer Dashboard</a></li>
                    <?php elseif ($_SESSION['role'] === 'participant'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>participant/dashboard.php">Participant Dashboard</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>auth/register.php">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>auth/login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container py-4">

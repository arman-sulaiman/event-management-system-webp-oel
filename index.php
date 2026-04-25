<?php
session_start();
$base_path = './';
$page_title = 'Home';
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row align-items-center g-5">
        
        <!-- Left Content -->
        <div class="col-md-6">
            <h1 class="fw-bold display-5 mb-3">
                Event Management System
            </h1>

            <p class="lead text-muted mb-4">
                A simple web application to create, manage, and register for seminars, workshops, and meetings.
            </p>

            <div class="d-flex gap-3">
                <a href="auth/login.php" class="btn btn-primary btn-lg px-4">
                    Login
                </a>
                <a href="auth/register.php" class="btn btn-outline-primary btn-lg px-4">
                    Register
                </a>
            </div>
        </div>

        <!-- Right Image -->
        <div class="col-md-6 text-center">
            <img 
                src="assets/index_pic.jpg" 
                alt="Event Management" 
                class="img-fluid rounded shadow"
                style="max-height: 360px; object-fit: cover;"
            >
        </div>

    </div>

    <!-- Feature Cards -->
    <div class="row mt-5 g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="fw-bold">Create Events</h5>
                    <p class="text-muted">
                        Organizers can create and manage events easily.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="fw-bold">Register Online</h5>
                    <p class="text-muted">
                        Participants can browse and register for events.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="fw-bold">Database Driven</h5>
                    <p class="text-muted">
                        All information is stored securely in MySQL.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard | Travel Planner</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
}

/* Cards */
.card-box {
    border-radius: 20px;
    transition: 0.3s;
    border: none;
}
.card-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

/* Hero section */
.hero {
    background: linear-gradient(rgba(13, 110, 253, 0.9), rgba(13, 110, 253, 0.7)), 
                url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1500&q=80');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 80px 0;
    margin-bottom: 40px;
}

/* Buttons */
.btn-rounded {
    border-radius: 50px;
    padding: 10px 25px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Travel<span class="text-primary">Planner</span>
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto text-uppercase small fw-bold">

                <li class="nav-item">
                    <a class="nav-link px-3" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="about.php">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="places.php">Places</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="things-to-do.php">Things To Do</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white ms-lg-3 px-4 py-2 shadow-sm" href="plan-trip.php">
                        Plan Now
                    </a>
                </li>

                <!-- USER NAME -->
                <li class="nav-item ms-lg-3">
                    <span class="nav-link text-white">
                        👤 <?php echo $_SESSION['user']; ?>
                    </span>
                </li>

                <!-- LOGOUT -->
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-danger rounded-pill px-4 shadow-sm" href="auth/logout.php">
                        Logout
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold">Welcome, <?php echo $_SESSION['user']; ?> 👋</h1>
        <p class="lead">Manage your trips and explore new destinations easily.</p>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="container">

    <!-- STATS -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card card-box shadow-sm p-4 text-center">
                <i class="bi bi-map text-primary fs-1 mb-3"></i>
                <h3 class="text-primary">5</h3>
                <p class="mb-0 text-muted">Planned Trips</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-box shadow-sm p-4 text-center">
                <i class="bi bi-geo-alt text-success fs-1 mb-3"></i>
                <h3 class="text-success">12</h3>
                <p class="mb-0 text-muted">Destinations</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-box shadow-sm p-4 text-center">
                <i class="bi bi-bicycle text-danger fs-1 mb-3"></i>
                <h3 class="text-danger">3</h3>
                <p class="mb-0 text-muted">Activities</p>
            </div>
        </div>

    </div>

    <!-- ACTION BUTTONS -->
    <div class="text-center mb-5">
        <a href="plan-trip.php" class="btn btn-primary btn-rounded me-2 shadow">
            <i class="bi bi-plus-circle me-1"></i> Plan New Trip
        </a>

        <a href="places.php" class="btn btn-outline-primary btn-rounded me-2">
            View Places
        </a>

        <a href="contact.php" class="btn btn-outline-secondary btn-rounded">
            Contact
        </a>
    </div>

    <!-- RECENT TRIPS -->
    <div class="card shadow-sm p-4 rounded-4 mb-5">
        <h4 class="fw-bold mb-3">Recent Trips</h4>
        <p class="text-muted">No trips added yet. Start planning your first adventure!</p>
    </div>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-4 mt-5">
    <p class="mb-0 small">Travel Planner © 2026</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
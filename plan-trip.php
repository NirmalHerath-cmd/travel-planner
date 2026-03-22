<?php
include("includes/db.php");
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

$success = "";
$error = "";

/* SAVE TO DATABASE */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $destination = $_POST['destination'];
    $date = $_POST['date'];
    $activity = $_POST['activity'];
    $people = $_POST['people'];
    $budget = $_POST['budget'];
    $notes = $_POST['notes'];

    $stmt = $conn->prepare("INSERT INTO trips (destination, date, activity, people, budget, notes)
                            VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssids", $destination, $date, $activity, $people, $budget, $notes);

    if ($stmt->execute()) {
        $success = "Trip added successfully!";
    } else {
        $error = "Failed to add trip!";
    }

    $stmt->close();
}

/* FETCH TRIPS */
$trips = $conn->query("SELECT * FROM trips ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>My Planner | Travel Planner</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; }

.planner-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    padding: 40px;
}

.trip-card {
    border-left: 5px solid #0d6efd;
    transition: 0.3s;
}
.trip-card:hover {
    transform: translateY(-5px);
}
</style>
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Travel<span class="text-primary">Planner</span>
        </a>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto fw-bold">

                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="places.php">Places</a></li>
                <li class="nav-item"><a class="nav-link" href="things-to-do.php">Things To Do</a></li>

                <li class="nav-item ms-lg-3">
                    <a class="btn btn-primary rounded-pill px-4 shadow-sm" href="auth/logout.php">
                        Logout
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-light rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                       href="contact.php"
                       style="width:45px; height:45px;">
                        <i class="bi bi-telephone-fill"></i>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Detailed Itinerary Builder</h2>
        <p class="text-muted">Plan your trips and view them below</p>
    </div>

    <!-- SUCCESS / ERROR -->
    <?php if($success) { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if($error) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <!-- FORM -->
    <div class="planner-card mb-5">

        <form method="POST">

            <div class="row g-4">

                <div class="col-md-4">
                    <label class="form-label fw-bold">Destination</label>
                    <input type="text" name="destination" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-bold">Activity</label>
                    <input type="text" name="activity" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Participants</label>
                    <input type="number" name="people" class="form-control" min="1" value="1" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Budget</label>
                    <input type="number" name="budget" class="form-control" step="0.01">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Notes</label>
                    <input type="text" name="notes" class="form-control">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill">
                        <i class="bi bi-plus-circle"></i> Add to Itinerary
                    </button>
                </div>

            </div>

        </form>

    </div>

    <!-- DISPLAY TRIPS -->
    <h4 class="fw-bold mb-3">Your Planned Trips</h4>

    <div class="row g-4">

        <?php if($trips->num_rows > 0) { ?>

            <?php while($row = $trips->fetch_assoc()) { ?>

                <div class="col-md-6">
                    <div class="card trip-card shadow-sm border-0 p-4">

                        <h5 class="fw-bold text-primary">
                            <?php echo $row['activity']; ?>
                        </h5>

                        <p class="mb-1">
                            <i class="bi bi-geo-alt-fill"></i>
                            <?php echo $row['destination']; ?>
                        </p>

                        <p class="mb-1">
                            <i class="bi bi-calendar-event"></i>
                            <?php echo $row['date']; ?>
                        </p>

                        <p class="mb-1">
                            <i class="bi bi-people-fill"></i>
                            <?php echo $row['people']; ?> People
                        </p>

                        <p class="mb-1 text-success fw-bold">
                            $<?php echo number_format($row['budget'],2); ?>
                        </p>

                        <?php if(!empty($row['notes'])) { ?>
                            <p class="small text-muted">
                                <?php echo $row['notes']; ?>
                            </p>
                        <?php } ?>

                    </div>
                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12 text-center text-muted">
                No trips added yet.
            </div>

        <?php } ?>

    </div>

</div>

<footer class="bg-dark text-white text-center p-4 mt-5">
    <p class="mb-0 small">Travel Planner © 2026</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
include("includes/db.php");

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {

        // Prepared statement (SAFE)
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "Message sent successfully!";
        } else {
            $error = "Database error!";
        }

        $stmt->close();

    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Contact | Travel Planner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1500&q=80');
    background-size: cover;
    background-position: center;
    min-height: 100vh;
}

.contact-card {
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
    color: white;
}

.form-control {
    border-radius: 50px;
    padding: 12px 20px;
}

textarea.form-control {
    border-radius: 20px;
}

.btn-custom {
    border-radius: 50px;
    padding: 10px;
    font-weight: 600;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Travel<span class="text-primary">Planner</span>
        </a>
        <a href="index.php" class="btn btn-outline-light btn-sm">Go To Home</a>
    </div>
</nav>

<!-- FORM -->
<div class="container d-flex align-items-center justify-content-center" style="min-height: 90vh;">
    <div class="col-md-6">

        <div class="card contact-card shadow-lg p-4">

            <div class="text-center mb-4">
                <h2 class="fw-bold">Contact Us</h2>
            </div>

            <?php if ($success) { ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php } ?>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>

                <div class="mb-4">
                    <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-custom">
                    <i class="bi bi-send me-2"></i> Send Message
                </button>

            </form>

        </div>

    </div>
</div>

<footer class="bg-dark text-white text-center p-3">
    <p class="mb-0 small">Travel Planner © 2026</p>
</footer>

</body>
</html>
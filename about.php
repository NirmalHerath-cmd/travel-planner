<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | Travel Planner</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        .hero-section {
            background: linear-gradient(rgba(13, 110, 253, 0.9), rgba(13, 110, 253, 0.7)), 
                        url("images/aboutBackground.png");
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
        }

        .feature-card {
            transition: all 0.3s ease;
            border-radius: 20px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        }

        .team-img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Creative Flow Section */
        .flow-step {
            position: relative;
            padding-left: 3rem;
            margin-bottom: 2rem;
        }
        .flow-step::before {
            content: "";
            position: absolute;
            left: 15px;
            top: 0;
            bottom: -2rem;
            width: 2px;
            background: #0d6efd;
            opacity: 0.2;
        }
        .flow-step:last-child::before { display: none; }
        .step-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 32px;
            height: 32px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            z-index: 1;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Travel<span class="text-primary">Planner</span></a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto text-uppercase small fw-bold">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active px-3" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="places.php">Places</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="things-to-do.php">Things To Do</a></li>
                <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-lg-3 px-4 py-2 shadow-sm" href="plan-trip.php">Plan Now</a></li>
                <li class="nav-item ms-lg-3"><a class="btn btn-primary rounded-pill px-4 shadow-sm" href="auth/logout.php">Logout</a></li>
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

<section class="hero-section text-center mb-5">
    <div class="container py-4">
        <h1 class="display-3 fw-bold">Our Story</h1>
        <p class="lead opacity-75">Simplifying the way you explore the world, one trip at a time.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row align-items-start g-5">
        <div class="col-md-6 pe-lg-5">
            <h6 class="text-primary fw-bold text-uppercase ls-2">Company Bio</h6>
            <h2 class="fw-bold mb-4 display-6">Redefining the Journey</h2>
            <p class="text-secondary lh-lg mb-4">
                <strong>Travel Planner</strong> is a modern travel management platform designed to simplify
                how people plan and experience their journeys. We bring destinations, activities, and schedules together in one seamless experience.
            </p>
            
            <div class="row g-4 pt-3 border-top">
                <div class="col-6">
                    <h2 class="fw-bold text-primary mb-0">50+</h2>
                    <p class="text-muted small fw-bold text-uppercase">Destinations</p>
                </div>
                <div class="col-6">
                    <h2 class="fw-bold text-primary mb-0">100%</h2>
                    <p class="text-muted small fw-bold text-uppercase">Project Success</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 bg-white p-5 rounded-4 shadow-sm">
            <h4 class="fw-bold mb-4">How it works</h4>
            
            <div class="flow-step">
                <div class="step-icon">1</div>
                <h6 class="fw-bold mb-1">Discover</h6>
                <p class="small text-muted mb-0">Browse through handpicked destinations and top activities.</p>
            </div>

            <div class="flow-step">
                <div class="step-icon">2</div>
                <h6 class="fw-bold mb-1">Organize</h6>
                <p class="small text-muted mb-0">Add your favorites to a custom, interactive itinerary.</p>
            </div>

            <div class="flow-step">
                <div class="step-icon">3</div>
                <h6 class="fw-bold mb-1">Explore</h6>
                <p class="small text-muted mb-0">Travel with a clear plan and make memories that last.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-5 my-5 border-top border-bottom">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-5 rounded-4 bg-light h-100 feature-card shadow-sm border-0">
                    <div class="mb-4 text-primary"><i class="bi bi-rocket-takeoff fs-1"></i></div>
                    <h4 class="fw-bold mb-3">Our Mission</h4>
                    <p class="text-secondary lh-base mb-0">To make travel planning organized and accessible through a digital platform that lets you focus on the experience, not the logistics.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-5 rounded-4 bg-light h-100 feature-card shadow-sm border-0">
                    <div class="mb-4 text-success"><i class="bi bi-eye fs-1"></i></div>
                    <h4 class="fw-bold mb-3">Our Vision</h4>
                    <p class="text-secondary lh-base mb-0">To inspire a generation of travelers to explore the world confidently by offering tools that transform vague ideas into clear, executable plans.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-5">
        <h6 class="text-primary fw-bold text-uppercase">The Creators</h6>
        <h2 class="fw-bold mb-3">Meet the Developers</h2>
        <div class="mx-auto bg-primary rounded" style="height: 4px; width: 60px;"></div>
    </div>
    
    <div class="row g-4 justify-content-center">
        <div class="col-lg-3 col-md-6">
            <div class="p-4 bg-white shadow-sm feature-card text-center">
                <img src="https://ui-avatars.com/api/?name=S+D&background=0D6EFD&color=fff" class="rounded-circle team-img mb-4" alt="Developer Portfolio">
                <h5 class="fw-bold mb-1">Student Developer</h5>
                <p class="text-primary small fw-bold mb-3">Lead Programmer</p>
                <p class="text-muted small mb-4 px-2">Focusing on front-end architecture and responsive user experiences.</p>
                <div class="d-flex justify-content-center gap-3 fs-5">
                    <a href="#" class="text-dark opacity-50 hover-primary"><i class="bi bi-github"></i></a>
                    <a href="#" class="text-dark opacity-50"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<footer class="bg-dark text-white pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 justify-content-between">
            
            <div class="col-lg-4 col-md-6 text-md-start text-center">
                <h4 class="fw-bold mb-3">Travel<span class="text-primary">Planner</span></h4>
                <p class="small opacity-75 mb-4" style="max-width: 350px;">
                    A specialized travel management platform developed for organized explorers. 
                    Built with modern web technologies for the COM 2303 project at Rajarata University.
                </p>
                <div class="d-flex justify-content-center justify-content-md-start gap-3 fs-5">
                    <a href="#" class="text-white opacity-75 hover-primary"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white opacity-75 hover-primary"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white opacity-75 hover-primary"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 text-md-start text-center">
                <h6 class="text-uppercase fw-bold mb-3 text-primary">Quick Links</h6>
                <ul class="list-unstyled small opacity-75">
                    <li class="mb-2"><a href="index.html" class="text-white text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="places.html" class="text-white text-decoration-none">Destinations</a></li>
                    <li class="mb-2"><a href="about.html" class="text-white text-decoration-none">About Project</a></li>
                    <li class="mb-2"><a href="plan-trip.html" class="text-white text-decoration-none">Trip Planner</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 text-md-start text-center">
                <h6 class="text-uppercase fw-bold mb-3 text-primary">Contact Support</h6>
                <div class="small opacity-75">
                    <p class="mb-2 d-flex align-items-start justify-content-center justify-content-md-start">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                        Kandy Road, Kurunegala, Sri Lanka
                    </p>
                    <p class="mb-2 d-flex align-items-center justify-content-center justify-content-md-start">
                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                        support@travelplanner.rjt.ac.lk
                    </p>
                    <p class="mb-2 d-flex align-items-center justify-content-center justify-content-md-start">
                        <i class="bi bi-telephone-fill text-primary me-2"></i>
                        +94 25 226 6645
                    </p>
                </div>
            </div>

        </div>

        <hr class="my-4 border-secondary opacity-25">

        <div class="row align-items-center">
            <div class="col-md-12 text-center">
                <p class="mb-0 small opacity-50">Travel Planner © 2026</p>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
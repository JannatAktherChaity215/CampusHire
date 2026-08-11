<?php
session_start();
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHire - Student Job Portal</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">

            <a class="navbar-brand fw-bold fs-3" href="#">
                CampusHire
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
    <a class="nav-link active" href="index.php">Home</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="pages/jobs.php">Jobs</a>
</li>

<li class="nav-item">
   <a class="nav-link" href="pages/about.php">About</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="pages/contact.php">Contact</a>
</li>
<?php if(isset($_SESSION['email'])) { ?>

    <?php if($_SESSION['role'] == "admin") { ?>

        <li class="nav-item">
            <a class="nav-link" href="pages/admin/dashboard.php">
                Admin Dashboard
            </a>
        </li>

    <?php } else { ?>

        <li class="nav-item">
            <a class="nav-link" href="pages/student/dashboard.php">
                Student Dashboard
            </a>
        </li>

    <?php } ?>

    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            Logout
        </a>
    </li>

<?php } else { ?>

    <li class="nav-item">
        <a class="nav-link" href="pages/login.php">
            Login
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="pages/register.php">
            Register
        </a>
    </li>

<?php } ?>


                </ul>

            </div>

        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Hero Section -->
    <section class="hero">

        <div class="container">

            <h1>Find Your Dream Internship & Part-Time Job</h1>

            <p>
                CampusHire helps students discover internships,
                part-time jobs and career opportunities.
            </p>

          <a href="pages/jobs.php" class="btn btn-light btn-custom me-3" id="browseBtn">
    Browse Jobs
</a>

<?php if(isset($_SESSION['role']) && $_SESSION['role'] == "admin") { ?>

<a href="pages/add-job.php" class="btn btn-outline-light btn-custom">
    Post Job
</a>

<?php } ?>

        </div>

    </section>
    <!-- Search Section -->
<section class="search-section py-5 bg-white">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                    
                            <h3 class="text-white mb-4">
    Search Your Dream Job
</h3>

<form action="pages/jobs.php" method="GET">

<div class="row">

    <div class="col-md-9 mb-3">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Job Title"
            list="jobList">

        <datalist id="jobList">
            <option value="Java Backend Developer">
            <option value="Software Engineer Intern">
            <option value="Web Developer">
            <option value="Graphic Designer">
            <option value="Campus Ambassador">
        </datalist>

    </div>

    <div class="col-md-3 mb-3">

        <button type="submit" class="btn btn-primary w-100">
            Search
        </button>

    </div>

</div>


</form>
</div>
</div>
</div>
</div>
</section>


    <!-- Features -->
<section class="py-5">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm border-0 p-4 h-100">

                    <h1>💼</h1>

                    <h4>Find Jobs</h4>

                    <p>
                        Discover part-time jobs & internships
                        from trusted employers.
                    </p>

                </div>

            </div>

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm border-0 p-4 h-100">

                    <h1>➕</h1>

                    <h4>Post Jobs</h4>

                    <p>
                        Employers can easily post jobs
                        and hire talented students.
                    </p>

                </div>

            </div>

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm border-0 p-4 h-100">

                    <h1>👥</h1>

                    <h4>Easy & Simple</h4>

                    <p>
                        A simple and user-friendly
                        job portal for everyone.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Job Categories -->
<section class="py-5">

    <div class="container">

        <h2 class="text-center mb-5">Job Categories</h2>

        <div class="row">

            <div class="col-md-3 mb-4">
                <div class="card text-center shadow-sm p-4">
                    <h1>💻</h1>
                    <h4>IT Jobs</h4>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card text-center shadow-sm p-4">
                    <h1>🎓</h1>
                    <h4>Internship</h4>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card text-center shadow-sm p-4">
                    <h1>📚</h1>
                    <h4>Tuition</h4>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card text-center shadow-sm p-4">
                    <h1>🏠</h1>
                    <h4>Remote Job</h4>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- Statistics -->
<section class="py-5 bg-primary text-white">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3">
                <h1>500+</h1>
                <p>Active Jobs</p>
            </div>

            <div class="col-md-3">
                <h1>150+</h1>
                <p>Companies</p>
            </div>

            <div class="col-md-3">
                <h1>2000+</h1>
                <p>Students</p>
            </div>

            <div class="col-md-3">
                <h1>100+</h1>
                <p>Internships</p>
            </div>

        </div>

    </div>

</section>
    <!-- Featured Jobs -->

    <section class="py-5 bg-light">

        <div class="container">

            <h2 class="text-center mb-5">
                Featured Jobs
            </h2>

            <div class="row">

                <div class="col-md-4">

                   <div class="card shadow" data-title="web developer intern" data-location="dhaka">

                        <div class="card-body">

                            <h4>Web Developer Intern</h4>

                            <p>Tech Company Ltd.</p>

                            <p>Dhaka</p>

                            <a href="#" class="btn btn-primary">
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card shadow" data-title="graphic designer" data-location="remote">

                        <div class="card-body">

                            <h4>Graphic Designer</h4>

                            <p>Creative Studio</p>

                            <p>Remote</p>

                            <a href="#" class="btn btn-primary">
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                   
                   <div class="card shadow" data-title="campus ambassador" data-location="chattogram">

                        <div class="card-body">

                            <h4>Campus Ambassador</h4>

                            <p>CampusHire</p>

                            <p>Chattogram</p>

                            <a href="#" class="btn btn-primary">
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

<!-- Call To Action -->
<section class="py-5 text-center bg-light">

    <div class="container">

        <h2 class="fw-bold">
            Ready to Start Your Career?
        </h2>

        <p class="text-muted">
            Join CampusHire today and discover amazing internship and job opportunities.
        </p>

        <a href="pages/register.php" class="btn btn-primary btn-lg me-2">
            Register Now
        </a>

        <a href="pages/jobs.php" class="btn btn-outline-primary btn-lg">
            Explore Jobs
        </a>

    </div>

</section>
    <!-- Footer -->

    <footer class="bg-dark text-white text-center p-4">

        <p class="mb-0">
            © 2026 CampusHire | Student Job Portal
        </p>

    </footer>


    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->

    <script src="js/script.js"></script>

</body>

</html>
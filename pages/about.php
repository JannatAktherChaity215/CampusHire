<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="../index.php">
            CampusHire
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="jobs.php">Jobs</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="about.php">About</a>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="contact.php">Contact</a>
</li>

                <?php if(isset($_SESSION['email'])) { ?>

                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">Logout</a>
                </li>

                <?php } else { ?>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="register.php">Register</a>
                </li>

                <?php } ?>

            </ul>
        </div>

    </div>
</nav>

<section class="container py-5">

    <h1 class="text-center mb-4">About CampusHire</h1>

    <p>
        CampusHire is a student job portal designed to connect students
        with internships, part-time jobs, remote jobs and career opportunities.
    </p>

    <p>
        Students can search jobs, apply online and track application status.
        Employers can post jobs and find talented students easily.
    </p>

    <h4>Key Features</h4>

    <ul>
        <li>Job Search & Filter</li>
        <li>Online Job Application</li>
        <li>Application Status Tracking</li>
        <li>Admin Dashboard</li>
        <li>User Authentication</li>
    </ul>

</section>

<footer class="bg-dark text-white text-center p-4">
    <p class="mb-0">© 2026 CampusHire | Student Job Portal</p>
</footer>

</body>
</html>
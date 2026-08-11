<?php
session_start();
include("../config.php");

$id = $_GET['id'];

$sql = "SELECT * FROM jobs WHERE id=$id";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="../index.php">
            CampusHire
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="jobs.php">Jobs</a>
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

<!-- Job Details -->
<section class="py-5">

<div class="container">

<div class="card shadow-lg border-0 p-5">

<h2 class="fw-bold">
<?php echo $row['title']; ?>
</h2>
<h5 class="text-primary mt-3">
<?php echo $row['company']; ?>
</h5>

<hr>

<p><strong>📍 Location:</strong>
<?php echo $row['location']; ?>
</p>

<p><strong>💰 Salary:</strong> 8,000 BDT</p>

<p><strong>🕒 Job Type:</strong> Internship</p>

<h4 class="mt-4">
Job Description
</h4>

<p>
<?php echo $row['description']; ?>
</p>

<h4 class="mt-4">
Requirements
</h4>

<ul>

<li>Basic HTML & CSS</li>

<li>JavaScript Knowledge</li>

<li>PHP Basics</li>

<li>Good Communication Skills</li>

</ul>

<a href="apply-job.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-lg mt-4">
Apply Now
</a>

</div>

</div>

</section>

<footer class="bg-dark text-white text-center p-4 mt-5">
© 2026 CampusHire | Student Job Portal
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
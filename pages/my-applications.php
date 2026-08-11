<?php
session_start();
include("../config.php");

$email = $_SESSION['email'];

$query = mysqli_query($conn,
"SELECT applications.*, jobs.title
FROM applications
INNER JOIN jobs
ON applications.job_id = jobs.id
WHERE applications.user_email='$email'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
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

                <li class="nav-item">
                    
                    </a>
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

<div class="container mt-5">

    <h2 class="mb-4">My Applications</h2>

    <table class="table table-bordered table-striped">

        <tr>
            <th>ID</th>
            <th>Job Title</th>
            <th>Applied At</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($query)){ ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['applied_at']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
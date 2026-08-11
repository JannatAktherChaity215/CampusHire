<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

// Admin trying to access Student Dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow text-center p-5">

        <h2 class="text-danger">Access Denied</h2>

        <p class="mt-3 fs-5">
            Admin users cannot access the Student Dashboard.
        </p>

        <a href="../admin/dashboard.php" class="btn btn-primary mt-3">
            Go to Admin Dashboard
        </a>

    </div>

</div>

</body>
</html>
<?php
exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="../../index.php">
            CampusHire
        </a>

        <div>
           <a href="../../index.php" class="btn btn-light me-2">Home</a>
<a href="../about.php" class="btn btn-light me-2">About</a>
<a href="../contact.php" class="btn btn-light me-2">Contact</a>
<a href="../jobs.php" class="btn btn-light me-2">Jobs</a>

            <a href="../../logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>

        </div>

    </div>
</nav>

<div class="container mt-5">

    <h2>Welcome, <?php echo $_SESSION['email']; ?></h2>

    <p class="text-muted">
        Student Dashboard
    </p>

    <hr>

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow p-4">

                <h4>Browse Jobs</h4>

                <p>View all available jobs.</p>

                <a href="../jobs.php" class="btn btn-primary">
                    Browse Jobs
                </a>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow p-4">

                <h4>My Applications</h4>

                <p>Track your applied jobs.</p>

                <a href="../my-applications.php" class="btn btn-success">
                    View Applications
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
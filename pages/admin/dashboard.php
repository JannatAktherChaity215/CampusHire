
<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

// Student trying to access Admin Dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] == "student") {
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
            Student users cannot access the Admin Dashboard.
        </p>

        <a href="../student/dashboard.php" class="btn btn-success mt-3">
            Go to Student Dashboard
        </a>

    </div>

</div>

</body>
</html>

<?php
exit();
}

include("../../config.php");

$user_query = mysqli_query($conn, "SELECT * FROM users");
$total_users = mysqli_num_rows($user_query);

$job_query = mysqli_query($conn, "SELECT * FROM jobs");
$total_jobs = mysqli_num_rows($job_query);

$app_query = mysqli_query($conn, "SELECT * FROM applications");
$total_applications = mysqli_num_rows($app_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8f9fa;
        }

        .dashboard-card{
            border:none;
            border-radius:15px;
            transition:0.3s;
        }

        .dashboard-card:hover{
            transform:translateY(-5px);
        }

        .dashboard-card h1{
            font-size:50px;
            font-weight:bold;
        }
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            CampusHire Admin
        </a>

        <div>
            <a href="../../index.php"
            class="btn btn-info btn-sm me-1">
               Home
            </a>

            <a href="dashboard.php" class="btn btn-primary me-1">Dashboard</a>

<a href="applications.php" class="btn btn-light me-1">Applications</a>

<a href="manage-jobs.php" class="btn btn-light me-1">Jobs</a>

<a href="manage-users.php" class="btn btn-light me-1">Users</a>
            <a href="../../logout.php" class="btn btn-danger btn-sm ms-1">
                Logout
            </a>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <h1 class="text-center fw-bold mb-5">
        Admin Dashboard
    </h1>

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card dashboard-card shadow text-center p-4">

                <h3>Total Users</h3>

                <h1><?php echo $total_users; ?></h1>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card dashboard-card shadow text-center p-4">

                <h3>Total Jobs</h3>

                <h1><?php echo $total_jobs; ?></h1>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card dashboard-card shadow text-center p-4">

                <h3>Total Applications</h3>

                <h1><?php echo $total_applications; ?></h1>

            </div>

        </div>

    </div>

    <div class="text-center mt-4">

        <a href="applications.php" class="btn btn-primary me-2">
            View Applications
        </a>

        <a href="manage-jobs.php" class="btn btn-success me-2">
            Manage Jobs
        </a>

        <a href="manage-users.php" class="btn btn-warning">
            Manage Users
        </a>

    </div>

</div>

</body>
</html>
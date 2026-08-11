<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

include("../../config.php");

$sql = "SELECT * FROM jobs";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - CampusHire Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            CampusHire Admin
        </a>

        <div>

            <a href="dashboard.php" class="btn btn-light me-1">Dashboard</a>

<a href="applications.php" class="btn btn-light me-1">Applications</a>

<a href="manage-jobs.php" class="btn btn-primary me-1">Jobs</a>

<a href="manage-users.php" class="btn btn-light me-1">Users</a>
            <a href="../../logout.php"
               class="btn btn-danger btn-sm">
               Logout
            </a>

        </div>

    </div>

</nav>

<!-- Manage Jobs -->

<div class="container mt-5">

    <h1 class="text-center mb-4">
        Manage Jobs
    </h1>
    <div class="text-end mb-3">
    <a href="../add-job.php" class="btn btn-success">
    + Add Job
</a>
</div>

    <table class="table table-bordered table-striped">

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Company</th>
            <th>Location</th>
            <th>Action</th>
        </tr>

        <?php 
        $serial = 1;
        while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $serial++; ?></td>

            <td><?php echo $row['title']; ?></td>

            <td><?php echo $row['company']; ?></td>

            <td><?php echo $row['location']; ?></td>

            <td>

                <a href="edit-job.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <a href="delete-job.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm">
                   Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
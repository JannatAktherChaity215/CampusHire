<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

include("../../config.php");

$query = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - CampusHire Admin</title>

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

<a href="manage-jobs.php" class="btn btn-light me-1">Jobs</a>

<a href="manage-users.php" class="btn btn-primary me-1">Users</a>

            <a href="../../logout.php"
               class="btn btn-danger btn-sm">
               Logout
            </a>

        </div>

    </div>

</nav>

<!-- Manage Users -->

<div class="container mt-5">

    <h1 class="text-center mb-4">
        Manage Users
    </h1>

    <!-- Add User Button -->
    <div class="text-end mb-3">
        <a href="../register.php" class="btn btn-success">
            + Add User
        </a>
    </div>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($query)) { ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td><?php echo $row['name']; ?></td>

                <td><?php echo $row['email']; ?></td>

                <td>
                    <a href="delete-user.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this user?')">
                        Delete
                    </a>
                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>
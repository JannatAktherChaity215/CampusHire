<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: ../login.php");
    exit();
}

include("../../config.php");

// Status Update
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    mysqli_query($conn,"UPDATE applications SET status='Approved' WHERE id='$id'");
    header("Location: applications.php");
    exit();
}

if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    mysqli_query($conn,"UPDATE applications SET status='Rejected' WHERE id='$id'");
    header("Location: applications.php");
    exit();
}

// Fetch Applications with Job Title
$sql = "SELECT applications.*, jobs.title
        FROM applications
        INNER JOIN jobs
        ON applications.job_id = jobs.id";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Applications - CampusHire Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="dashboard.php">
CampusHire Admin
</a>

<div>

<a href="dashboard.php" class="btn btn-light me-1">Dashboard</a>

<a href="applications.php" class="btn btn-primary me-1">Applications</a>

<a href="manage-jobs.php" class="btn btn-light me-1">Jobs</a>

<a href="manage-users.php" class="btn btn-light me-1">Users</a>

<a href="../../logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="text-center mb-4">
Job Applications
</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>User Email</th>
<th>Job Title</th>
<th>Applied At</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_email']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['applied_at']; ?></td>

<td>

<?php

if($row['status']=="Pending"){

echo "<span class='badge bg-warning text-dark'>Pending</span>";

}elseif($row['status']=="Approved"){

echo "<span class='badge bg-success'>Approved</span>";

}else{

echo "<span class='badge bg-danger'>Rejected</span>";

}

?>

</td>

<td>

<a href="?approve=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">
Approve
</a>

<a href="?reject=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm">
Reject
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>

</html>
<?php
include("../../config.php");

$query = mysqli_query($conn, "SELECT * FROM applications");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Applications</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Manage Applications</h2>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>User Email</th>
            <th>Job ID</th>
            <th>Applied At</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($query)){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['user_email']; ?></td>

            <td><?php echo $row['job_id']; ?></td>

            <td><?php echo $row['applied_at']; ?></td>

            <td><?php echo $row['status']; ?></td>
            <td>

<a href="approve.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">
Approve
</a>

<a href="reject.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm">
Reject
</a>

</td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
<?php
include("../../config.php");

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM jobs WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if(isset($_POST['update_job'])) {

    $title = $_POST['title'];
    $company = $_POST['company'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    mysqli_query($conn,
    "UPDATE jobs
     SET title='$title',
         company='$company',
         location='$location',
         description='$description'
     WHERE id='$id'");

    header("Location: manage-jobs.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Edit Job</h2>

    <form method="POST">

        <div class="mb-3">
            <label>Job Title</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="<?php echo $row['title']; ?>">
        </div>

        <div class="mb-3">
            <label>Company</label>
            <input type="text"
                   name="company"
                   class="form-control"
                   value="<?php echo $row['company']; ?>">
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text"
                   name="location"
                   class="form-control"
                   value="<?php echo $row['location']; ?>">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="5"><?php echo $row['description']; ?></textarea>
        </div>

        <button type="submit"
                name="update_job"
                class="btn btn-success">
            Update Job
        </button>

    </form>

</div>

</body>
</html>
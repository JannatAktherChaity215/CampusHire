<?php
session_start();
include("../config.php");
if(isset($_POST['submit_job'])){

    $title = $_POST['title'];
    $company = $_POST['company'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $sql = "INSERT INTO jobs(title, company, location, description)
            VALUES('$title', '$company', '$location', '$description')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Job Added Successfully!');</script>";
    }else{
        echo "<script>alert('Failed to Add Job!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Job - CampusHire</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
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

                    <li class="nav-item">
                        <a class="nav-link active" href="add-job.php">Add Job</a>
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

    <!-- Add Job Form -->
    <section class="py-5">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-8">

                    <div class="card shadow border-0 p-4">

                        <h2 class="text-center mb-4">
                            Post a New Job
                        </h2>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Job Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter job title">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company" class="form-control" placeholder="Enter company name">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select">
                                    <option>Select Category</option>
                                    <option>IT</option>
                                    <option>Design</option>
                                    <option>Marketing</option>
                                    <option>Writing</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Location</label>
                     <input type="text" name="location" class="form-control" placeholder="Dhaka">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Salary</label>
                                <input type="text" class="form-control" placeholder="10000 BDT">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Job Type</label>
                                <select class="form-select">
                                    <option>Internship</option>
                                    <option>Part-Time</option>
                                    <option>Full-Time</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Application Deadline</label>
                                <input type="date" class="form-control">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Job Description</label>

                                <textarea name="description" class="form-control" rows="5"
                                 placeholder="Write job description..."></textarea>
                            </div>

                            <button type="submit" name="submit_job" class="btn btn-primary w-100">
                            Submit Job
                        </button>
                       </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-4">

        <p class="mb-0">
            © 2026 CampusHire | Student Job Portal
        </p>

    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
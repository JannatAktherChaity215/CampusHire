
<?php
session_start();
include("../config.php");

$search = "";
$category = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

if(isset($_GET['category'])){
    $category = $_GET['category'];
}

$sql = "SELECT * FROM jobs WHERE 1";

if($search != ""){
    $sql .= " AND title LIKE '%$search%'";
}

if($category != "" && $category != "All"){
    $sql .= " AND category='$category'";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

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
                    <a class="nav-link active" href="jobs.php">Jobs</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>

                <?php if(isset($_SESSION['email'])) { ?>

                <li class="nav-item">
                <li class="nav-item">
                <a class="nav-link" href="my-applications.php">
                 My Applications
                 </a>
                 </li>
                 </li>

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
<section class="py-5 bg-light">

    <div class="container">

        <h1 class="text-center fw-bold mb-4">
            Available Jobs
        </h1>

        <form method="GET">

    <div class="row mb-4">

        <div class="col-md-6">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search jobs..."
                value="<?php echo $search; ?>">

        </div>

        <div class="col-md-3">

            <select name="category" class="form-select">

                <option value="All">All Categories</option>
                <option value="IT">IT</option>
                <option value="Design">Design</option>
                <option value="Marketing">Marketing</option>
                <option value="Others">Others</option>

            </select>

        </div>

        <div class="col-md-3">

            <button
                type="submit"
                class="btn btn-primary w-100">
                Search
            </button>

        </div>

    </div>

</form>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card shadow mb-4">

    <div class="card-body">

        <h4><?php echo $row['title']; ?></h4>

        <p class="text-muted">
            📍 <?php echo $row['location']; ?>
        </p>

        <p>
            <?php echo $row['description']; ?>
        </p>

        <p>
            <strong>Company:</strong>
            <?php echo $row['company']; ?>
        </p>

        <a href="job-details.php?id=<?php echo $row['id']; ?>"
           class="btn btn-primary">
           View Details
        </a>

    </div>

</div>

<?php } ?>

    </div>

</section>

<footer class="bg-dark text-white text-center p-4">

    <p class="mb-0">
        © 2026 CampusHire | Student Job Portal
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
session_start();
include("../config.php");

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    if ($_SESSION['role'] == "admin") {

    header("Location: admin/dashboard.php");
    exit();

} else {

    header("Location: student/dashboard.php");
    exit();

}

} else {

    echo "<script>alert('Invalid Email or Password!');</script>";

}

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CampusHire</title>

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
                        <a class="nav-link active" href="login.php">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    <!-- Login Section -->
    <section class="py-5">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-5">

                    <div class="card shadow border-0 p-4">

                        <h2 class="text-center mb-4">
                            Login
                        </h2>

                  <form method="POST">

                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
    type="email"
    name="email"
    id="loginEmail"
    class="form-control"
    placeholder="Enter your email">

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Password
                                </label>

                                <input
    type="password"
    name="password"
    id="loginPassword"
    class="form-control"
    placeholder="Enter your password">
                            </div>

                            <button
    type="submit"
    name="login"
    class="btn btn-primary w-100">
    Login
</button>

                        </form>

                        <p class="text-center mt-4 mb-0">

                            Don't have an account?

                            <a href="register.php">
                                Register
                            </a>

                        </p>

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

<!-- Custom JS -->
<script src="../js/script.js"></script>

</body>

</html>
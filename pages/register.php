
<?php
include("../config.php");

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Confirm Password Empty Check
    if (empty($confirm_password)) {
        echo "<script>alert('Please confirm your password!');</script>";
    }

    // Password Match Check
    else if ($password != $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    }

    else {

        // Email Already Exists Check
        $check = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {

            echo "<script>alert('Email already exists!');</script>";

        } else {

            $sql = "INSERT INTO users(name, email, password)
                    VALUES('$name', '$email', '$password')";

            if (mysqli_query($conn, $sql)) {

                echo "<script>
                        alert('Registration Successful!');
                        window.location='login.php';
                      </script>";

            } else {

                echo "<script>
                        alert('Registration Failed!');
                      </script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CampusHire</title>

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
                        <a class="nav-link" href="login.php">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="register.php">Register</a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    <!-- Register Section -->
    <section class="py-5">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-6">

                    <div class="card shadow border-0 p-4">

                        <h2 class="text-center mb-4">
                            Register
                        </h2>

                       <form method="POST">

    <div class="mb-3">

        <label class="form-label">
            Full Name
        </label>

        <input
            type="text"
             name="name"
            id="registerName"
            class="form-control"
            placeholder="Enter your full name">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Email
        </label>

        <input
            type="email"
              name="email"
            id="registerEmail"
            class="form-control"
            placeholder="Enter your email">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Password
        </label>

        <input
            type="password"
             name="password"
            id="registerPassword"
            class="form-control"
            placeholder="Create a password">

    </div>

    <div class="mb-4">

        <label class="form-label">
            Confirm Password
        </label>

        <input
    type="password"
    name="confirm_password"
    id="confirmPassword"
    class="form-control"
    placeholder="Confirm password">

    </div>

    <button
     type="submit" name="register" class="btn btn-primary w-100">
        Create Account
    </button>

</form>

                        <p class="text-center mt-4 mb-0">

                            Already have an account?

                            <a href="login.php">
                                Login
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
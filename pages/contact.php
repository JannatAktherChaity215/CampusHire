<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - CampusHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="../index.php">
            CampusHire
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="jobs.php">Jobs</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="contact.php">Contact</a>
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

<section class="container py-5">

    <h1 class="text-center mb-4">Contact Us</h1>

    <div class="card shadow p-4">

        <h4>CampusHire Team</h4>

        <p><strong>Email:</strong> support@campushire.com</p>

        <p><strong>Phone:</strong> +880 1712-345678</p>

        <p><strong>Address:</strong> Metropolitan University, Sylhet, Bangladesh</p>

        <hr>

        <h5>Send Us a Message</h5>

        <form>

            <div class="mb-3">
                <input type="text"
                       class="form-control"
                       placeholder="Your Name">
            </div>

            <div class="mb-3">
                <input type="email"
                       class="form-control"
                       placeholder="Your Email">
            </div>

            <div class="mb-3">
                <textarea class="form-control"
                          rows="5"
                          placeholder="Your Message"></textarea>
            </div>

            <button
type="button"
class="btn btn-primary"
onclick="alert('Message Sent Successfully!')">
Send Message
</button>

        </form>

    </div>

</section>

<footer class="bg-dark text-white text-center p-4">
    <p class="mb-0">
        © 2026 CampusHire | Student Job Portal
    </p>
</footer>

</body>
</html>
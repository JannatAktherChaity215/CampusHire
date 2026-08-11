<?php
session_start();
include("../config.php");

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];
$job_id = $_GET['id'];

$sql = "INSERT INTO applications(user_email, job_id, status)
        VALUES('$user_email', '$job_id', 'Pending')";

if(mysqli_query($conn, $sql)){
    echo "<script>
            alert('Application Submitted Successfully!');
            window.location='jobs.php';
          </script>";
}
?>
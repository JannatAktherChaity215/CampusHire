<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

include("../../config.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {

        header("Location: manage-users.php");
        exit();

    } else {

        echo "Delete Failed!";

    }

} else {

    header("Location: manage-users.php");
    exit();

}
?>
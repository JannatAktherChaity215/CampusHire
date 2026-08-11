<?php
include("../../config.php");

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE applications
SET status='Rejected'
WHERE id='$id'");

header("Location: manageapplications.php");
exit();
?>
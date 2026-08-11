<?php

include("../../config.php");

$id = $_GET['id'];

$sql = "DELETE FROM jobs WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    
    header("Location: manage-jobs.php");

}else{

    echo "Delete Failed!";

}

?>
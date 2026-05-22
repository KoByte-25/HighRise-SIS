<?php
    $username = isset($_GET["username"])?trim($_GET["username"]):"";
    $approval = "approved";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $updateQuery = "update studentaccount set approval='$approval' where stuusername='$username'";

    if($conn->query($updateQuery))
    {
        header("location: ../adminhome.php");
    }


?>
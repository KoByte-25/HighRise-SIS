<?php
    $username = isset($_GET["username"])?trim($_GET["username"]):"";
    $approval = "approved";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $updateQuery = "update teacheraccount set approval='$approval' where trusername='$username'";

    if($conn->query($updateQuery))
    {
        header("location: ../admintr.php");
    }


?>
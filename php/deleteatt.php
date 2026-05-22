<?php
  $conn = new mysqli("localhost", "root", "root", "highrise");

    $date = $_GET["date"];
    $cid = $_GET["cid"];

    $deleteQuery = "delete from attendance where cid='$cid' and date='$date'";
    if($conn->query($deleteQuery))
    {
        header("location: ../attendance.php?cid=$cid");
    }
?>
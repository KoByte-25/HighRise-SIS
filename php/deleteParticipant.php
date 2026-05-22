<?php
    $eid = $_GET["eid"];
    $cid = $_GET["cid"];
    
    $conn = new mysqli("localhost", "root", "root", "highrise");

    $deleteQuery = "delete from enrollment where eid=$eid";

    if($conn->query($deleteQuery))
    {
        header("location: ../participants.php?cid=$cid");
    }
?>
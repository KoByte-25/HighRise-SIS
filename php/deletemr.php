<?php
    $conn = new mysqli("localhost", "root", "root", "highrise");
    $stuusername = $_GET["stuusername"];
    $sem = $_GET["sem"];

    $deleteQuery = "delete from moduleresult where stuusername='$stuusername' and semester='$sem'";
    if($conn->query($deleteQuery))
    {
        header("location: ../trhomepage.php");
    }


?>
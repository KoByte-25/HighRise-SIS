<?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $stuusername = $_GET["stuusername"];

        $deleteQuery = "delete from changesemtemp where stuusername='$stuusername'";
        if($conn->query($deleteQuery))
        {
            header("location: ../adminstuacc.php");
        }
?>
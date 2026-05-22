<?php
    $conn = new mysqli("localhost", "root", "root", "highrise");

    $stuusername = $_GET["stuusername"];
    $eduyear = $_GET["eduyear"];
    $sem = $_GET["sem"];

    $selectQuery = "select * from changesemtemp where stuusername='$stuusername'";

    $result = $conn->query($selectQuery);

    if($r = $result->fetch_array())
    {
        $updateQuery = "update studentdetails set eduyear='$eduyear', sem='$sem' where stuusername='$stuusername'";
        if($conn->query($updateQuery))
        {
            $deleteQuery = "delete from changesemtemp where stuusername='$stuusername'";
            if($conn->query($deleteQuery))
            {
                header("location: ../adminstuacc.php");
            }
            
        }
    }

?>
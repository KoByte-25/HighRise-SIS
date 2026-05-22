<?php

    session_start();
    
    $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
    $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $stuusername = isset($_POST["stuusername"])?$_POST["stuusername"]:"";
    $eduyear = isset($_POST["eduyear"])?$_POST["eduyear"]:"";
    $sem = isset($_POST["sem"])?$_POST["sem"]:"";

    $selectQuery = "select * from changesemtemp where stuusername='$stuusername'";
    $result = $conn->query($selectQuery);
    if($result->num_rows>0)
    {
        if($en!="")
        {
            header("location: ../studentdetails.php?errorMessage=Please wait for admin approval.");
        }
        else if($mm!="")
        {
            header("location: ../studentdetails.php?errorMessage=Admin မှ စိစစ်နေပါသည် ခေတ္တစောင့်ပါ။");
        }
    }
    else
    {
        $insertQuery = "insert into changesemtemp(stuusername, eduyear, sem) values ('$stuusername', '$eduyear', '$sem')";
        if($conn->query($insertQuery))
        {
            header("location: ../studentdetails.php");
        }
    }
?>
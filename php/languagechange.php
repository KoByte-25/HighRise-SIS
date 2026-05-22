<?php
    session_start();

    $mmsession = isset($_SESSION["mmsession"])? $_SESSION["mmsession"] : "";
    $ensession = isset($_SESSION["ensession"])? $_SESSION["ensession"] : "";

    if(isset($_POST["en"]))
    {
        if($mmsession!="")
        {
            unset($_SESSION["mmsession"]);
        }
        $_SESSION["ensession"]="english session start";
        header("location: ../highrise.php");
    }

    else if(isset($_POST["mm"]))
    {
        if($ensession!="")
        {
            unset($_SESSION["ensession"]);
        }
        $_SESSION["mmsession"]="myanmar session start";
        header("location: ../highrise.php");

    }
?>
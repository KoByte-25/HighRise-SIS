<?php

$admun = "Admin1";
$admpwd = "admin1";
$username = isset($_POST["username"])?trim($_POST["username"]):"";
$password = isset($_POST["password"])?trim($_POST["password"]):"";

if(isset($_POST["login"]))
{

    if($username==$admun && $password==$admpwd)
        {
            header("location: ../adminhome.php");
        }

    else
    {
        header("location: ../adminlogin.php?message=wrong admin username");
    }
}
elseif(isset($_POST["back"]))
{
    header("location: ../highrise.php");
}
?>
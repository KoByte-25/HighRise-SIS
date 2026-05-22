<?php
    session_start();

    unset($_SESSION["fmusername"]);

    header("location: ../highrise.php");
?>
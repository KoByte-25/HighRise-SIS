<?php
    session_start();

    unset($_SESSION["stuusername"]);

    header("location: ../highrise.php");
?>
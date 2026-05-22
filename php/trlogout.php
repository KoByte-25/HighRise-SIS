<?php
    session_start();

    unset($_SESSION["trusername"]);

    header("location: ../highrise.php");
?>
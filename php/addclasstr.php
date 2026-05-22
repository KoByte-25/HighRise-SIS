<?php
    $conn = new mysqli("localhost", "root", "root", "highrise");

    $sem = isset($_POST["sem"])?$_POST["sem"]:"";
    $trusername = isset($_POST["trusername"])?$_POST["trusername"]:"";

    $insertQuery = "insert into classteacher(semester, trusername) values('$sem', '$trusername')";

    if($conn->query($insertQuery))
    {
        header("location: ../admintracc.php");
    }

?>
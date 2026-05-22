<?php
    $ccode = trim($_POST["ccode"]);
    $cname = trim($_POST["cname"]);
    $trusername = trim($_POST["trusername"]);
    $csem = trim($_POST["csem"]);

    $cphotoname = $_FILES["cphoto"]["name"];
    $cphoto = "files/coursephoto/" . $cphotoname;

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $insertQuery = "insert into course(ccode, cname, trusername, csem, cphoto) values ('$ccode', '$cname', '$trusername', '$csem', '$cphoto')";

    if($conn->query($insertQuery))
    {
        if(!file_exists("../".$cphoto))
        {
            move_uploaded_file($_FILES["cphoto"]["tmp_name"], "../".$cphoto);
        }
        header("Location: ../trhomepage.php");
    }

?>
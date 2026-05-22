<?php
    $conn = new mysqli("localhost", "root", "root", "highrise");

    $rcfilename = $_FILES["rc"]["name"];
    $rcfilelocation = "files/reportcards/" . $rcfilename;
    $sem = trim($_POST["sem"]);
    $stuusername = trim($_POST["stuusername"]);

    $insertQuery = "insert into moduleresult(rcfilename, rcfilelocation, semester, stuusername) values ('$rcfilename', '$rcfilelocation', '$sem', '$stuusername')";
    if($conn->query($insertQuery))
    {
        if(!file_exists("../".$rcfilelocation))
        {
            move_uploaded_file($_FILES["rc"]["tmp_name"], "../".$rcfilelocation);
        }
        header("location: ../trhomepage.php");
    }
?>
<?php
    $conn = new mysqli("localhost", "root", "root", "highrise");

    $sem = isset($_POST["sem"])?$_POST["sem"]:"";
    $trusername = isset($_POST["trusername"])?$_POST["trusername"]:"";

    if($sem == "None")
    {
	    $deleteQuery = "delete from classteacher where trusername='$trusername'";

	    if($conn->query($deleteQuery))
	    {
	        header("location: ../admintracc.php");
	    }
	}
	else
	{
		$updateQuery = "update classteacher set semester='$sem' where trusername='$trusername'";

	    if($conn->query($updateQuery))
	    {
	        header("location: ../admintracc.php");
	    }
	}

?>
<?php
    session_start();
    
    $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
    $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $fmusername = isset($_POST["fmusername"])?trim($_POST["fmusername"]):"";
    $fmpassword = isset($_POST["fmpassword"])?trim($_POST["fmpassword"]):"";

    $selectQuery = "select * from familyaccount where fmusername='$fmusername'";
    $result = $conn->query($selectQuery);
    if($result->num_rows>0)
    {
        while($r = $result->fetch_array())
        {
            if($fmpassword==$r[2])
            {
                $_SESSION["fmusername"]=$fmusername;
                header("location: ../familyhomepage.php");
            }
            else
            {
                if($en!="")
                {
                    header("location: ../familylogin.php?message=wrong password");
                }
                else if($mm!="")
                {
                    header("location: ../familylogin.php?message=လျှို့ဝှက်နံပါတ် မှားနေပါသည်။");
                }          
                exit;
            }
        }

    }
    else
    {
        if($en!="")
        {
            header("location: ../familylogin.php?message=username not found");
        }
        else if($mm!="")
        {
            header("location: ../familylogin.php?message=အသုံးပြုသူအမည် မှားနေပါသည်။");
        }          
        exit;
    }

?>
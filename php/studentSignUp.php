<?php
    session_start();

    
  $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
  $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

    $trusername = isset($_SESSION["trusername"])? $_SESSION["trusername"]:"";

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $confirmpassword = trim($_POST["confirmpassword"]);
    $fullname = trim($_POST["fullname"]);
    $approval = "waiting";

    if($password==$confirmpassword)
    {
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select * from studentaccount where stuusername='$username'";
        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            if($en!="")
            {
                header("location: ../stuSignup.php?message=username taken");
            }
            else if($mm!="")
            {
                header("location: ../stuSignup.php?message=အသုံးပြုသူအမည်ရှိပြီးသားဖြစ်နေပါသည်။");
            }              
            exit;
            
        }
        else
        {
            $insertQuery = "insert into studentaccount(stuusername, stupassword, stufullname, approval) values ('$username', '$password', '$fullname', '$approval')";
            if($conn->query($insertQuery))
            {
                header("location: ../highrise.php");
                if(isset($trusername))
                {
                    unset($_SESSION["trusername"]);
                }
                $_SESSION["stuusername"]=$username;
                exit;
            }
        }
    }
    else
    {
        if($en!="")
        {
            header("location: ../stuSignup.php?message=passwords are not same");
        }
        else if($mm!="")
        {
            header("location: ../stuSignup.php?message=လျှို့ဝှက်နံပါတ်များမတူညီပါ။");
        }          
        exit;
    }
?>
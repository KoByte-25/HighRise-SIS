<?php
    session_start();

    $stuusername = isset($_SESSION["stuusername"])? $_SESSION["stuusername"]:"";

    
  $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
  $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

    $trusername = trim($_POST["trusername"]);
    $password = trim($_POST["password"]);
    $confirmPassword = trim($_POST["confirmPassword"]);
    $fullName = trim($_POST["fullName"]);
    $prefix = trim($_POST["prefix"]);
    $approval = "waiting";

    $phno = trim($_POST["phno"]);
    $email = trim($_POST["email"]);

    if($password==$confirmPassword)
    {

        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select * from teacheraccount where trusername='$trusername'";
        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            if($en!="")
            {
                header("location: ../trsignup.php?message=username taken");
            }
            else if($mm!="")
            {
                header("location: ../trsignup.php?message=အသုံးပြုသူအမည်ရှိပြီးသားဖြစ်နေပါသည်။");
            }               
            exit;
            
        }
        else
        {
            $insertQuery = "insert into teacheraccount(trusername, trpassword, trfullname, prefix, approval, trphno, tremail) values ('$trusername', '$password', '$fullName', '$prefix', '$approval' ,'$phno', '$email')";
            if($conn->query($insertQuery))
            {
                header("location: ../trlogin.php");
                if(isset($stuusername))
                {
                    unset($_SESSION["stuusername"]);
                }
                $_SESSION["trusername"]=$trusername;
                exit;
            }
        }
    }
    else
    {
        if($en!="")
        {
            header("location: ../trsignup.php?message=passwords are not same");
        }
        else if($mm!="")
        {
            header("location: ../trsignup.php?message=လျှို့ဝှက်နံပါတ်များ မတူညီပါ");
        }           
        exit;
    }
?>
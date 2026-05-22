<?php
    session_start();

    $trusername = isset($_SESSION["trusername"])? $_SESSION["trusername"]:"";

    
  $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
  $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";  

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $approval = "approved";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    
    $selectQuery = "select * from studentaccount where stuusername='$username'";
        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            while($r = $result->fetch_array())
            {
                if($r[1]==$password)
                {
                    if($r[3]==$approval)
                    {
                        header("location: ../stuhomepage.php");
                        if(isset($trusername))
                        {
                            unset($_SESSION["trusername"]);
                        }
                        $_SESSION["stuusername"]=$username;
                        exit;
                    }
                    else
                    {
                        if($en!="")
                        {
                            header("location: ../highrise.php?message=Please wait for Admin approval");
                        }
                        else if($mm!="")
                        {
                            header("location: ../highrise.php?message=Admin ဘက်မှ အကောင့်အချက်အလက်များ စိစစ်နေပါသည်။ ခေတ္တစောင့်ပါ။ ");
                        }
                        exit;
                    }      
                }
                else
                {
                    if($en!="")
                    {
                        header("location: ../highrise.php?message=wrong password");
                    }
                    else if($mm!="")
                    {
                        header("location: ../highrise.php?message=လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်");
                    }
                    exit;
                }
            }
            
        }
        else
        {
            if($en!="")
            {
                header("location: ../highrise.php?message=wrong username");
            }
            else if($mm!="")
            {
                header("location: ../highrise.php?message=အသုံးပြုအမည် မှားယွင်းနေပါသည်");
            }        
            exit;
        }
?>
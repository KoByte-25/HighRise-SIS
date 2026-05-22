<?php
    session_start();

    $stuusername = isset($_SESSION["stuusername"])? $_SESSION["stuusername"]:"";

    
    $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
    $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";
    
    $trusername = trim($_POST["trusername"]);
    $trpassword = trim($_POST["trpassword"]);
    $approval = "approved";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $selectQuery = "select * from teacheraccount where trusername='$trusername'";
    $result = $conn->query($selectQuery);
    if($result->num_rows > 0)
    {
        while($r = $result->fetch_array())
        {
            if($trpassword==$r[1])
            {
                if($r[4]==$approval)
                {
                    header("location: ../trhomepage.php");
                    if(isset($stuusername))
                    {
                        unset($_SESSION["stuusername"]);
                    }
                    $_SESSION["trusername"]=$trusername;
                    exit;   
                }  
                else
                {
                    if($en!="")
                    {
                        header("location: ../trlogin.php?message=Please wait for Admin approval");
                    }
                    else if($mm!="")
                    {
                        header("location: ../trlogin.php?message=Admin ဘက်မှ အကောင့်အချက်အလက်များ စိစစ်နေပါသည်။ ခေတ္တစောင့်ပါ။ ");
                    }
                    exit;
                }

            }
            else
            {
                if($en!="")
                {
                    header("location: ../trlogin.php?message=wrong password");
                }
                else if($mm!="")
                {
                    header("location: ../trlogin.php?message=လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်");
                }                  
                exit;
            } 
        }
        
    }
    else
    {
        if($en!="")
        {
            header("location: ../trlogin.php?message=wrong username");
        }
        else if($mm!="")
        {
            header("location: ../trlogin.php?message=အသုံးပြုအမည် မှားယွင်းနေပါသည်");
        }           
        exit;
    }
?>
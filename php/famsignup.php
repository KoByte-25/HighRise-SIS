<?php
   session_start();
    
   $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
   $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $fmusername = isset($_POST["fmusername"])?trim($_POST["fmusername"]):"";
    $fmfullName = isset($_POST["fmfullName"])?trim($_POST["fmfullName"]):"";
    $fmphno = isset($_POST["fmphno"])?trim($_POST["fmphno"]):"";
    $fmemail = isset($_POST["fmemail"])?trim($_POST["fmemail"]):"";
    $stuusername = isset($_POST["stuusername"])?trim($_POST["stuusername"]):"";
    $fmpassword = isset($_POST["fmpassword"])?trim($_POST["fmpassword"]):"";
    $fmconfirmPassword = isset($_POST["fmconfirmPassword"])?trim($_POST["fmconfirmPassword"]):"";

    if($fmpassword==$fmconfirmPassword)
    {
        $selectQuery = "SELECT studentfather.stufusername, studentmother.stumusername from studentdetails,studentfather,studentmother WHERE studentdetails.stuusername=studentfather.stuusername and studentdetails.stuusername=studentmother.stuusername and studentdetails.stuusername='$stuusername'";
        $result = $conn->query($selectQuery);
        if($result->num_rows>0)
        {
            while($r = $result->fetch_array())
            {
                if($fmusername==$r[0] || $fmusername==$r[1])
                {
                    $selectfmacc = "select * from familyaccount where fmusername='$fmusername'";
                    $fmaccres = $conn->query($selectfmacc);
                    if($fmaccres->num_rows>0)
                    {
                        if($en!="")
                        {
                            header("location: ../familysignup.php?message=guardian account user name taken. Check for logging in.");
                        }
                        else if($mm!="")
                        {
                            header("location: ../familysignup.php?message=အုပ်ထိန်းသူ အသုံးပြုသူ အမည်ရှိနေပြီးသားဖြစ်ပါသည်။ login ဝင်ကြည့်ပါ။");
                        }          
                        exit;
                    }
                    else
                    {
                        $insertQuery = "insert into familyaccount(fmusername, fmpassword, fmfullname, fmphno, fmemail, stuusername) values ('$fmusername', '$fmpassword', '$fmfullName', '$fmphno', '$fmemail', '$stuusername')";
                        if($conn->query($insertQuery))
                        {
                            $_SESSION["fmusername"]=$fmusername;
                            header("location: ../familyhomepage.php");
                        }
                    }

                }
                else
                {
                    if($en!="")
                    {
                        header("location: ../familysignup.php?message=Wrong guardian user name for student user name '$stuusername'. You can ask the student about guardian user name to use.");
                    }
                    else if($mm!="")
                    {
                        header("location: ../familysignup.php?message=$stuusername အတွက် အုပ်ထိန်းသူ အသုံးပြုသူ အမည်မှားနေပါသည်။ အုပ်ထိန်းသူ အသုံးပြုသူအမည် အဖြစ်အသုံးပြုရမည့် အမည်ကို ကျောင်းသားအားမေးမြန်းနိုင်ပါသည်။");
                    }          
                    exit;
                }
            }

        }
        else
        {
            if($en!="")
            {
                header("location: ../familysignup.php?message=There is no student user name like $stuusername");
            }
            else if($mm!="")
            {
                header("location: ../familysignup.php?message=$stuusername ဆိုသည့် ကျောင်းသား အသုံးပြုသူအမည် မရှိပါ။");
            }          
            exit;
        }

    }
    else
    {
        if($en!="")
        {
            header("location: ../familysignup.php?message=passwords are not same");
        }
        else if($mm!="")
        {
            header("location: ../familysignup.php?message=လျှို့ဝှက်နံပါတ်များမတူညီပါ။");
        }          
        exit;
    }
?>
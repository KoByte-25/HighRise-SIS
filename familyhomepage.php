<?php
  session_start();

  $fmusername = $_SESSION["fmusername"];

  $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
  $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <title>High Rise SIS </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    
    <link rel="stylesheet" href="fonts/icomoon/style.css">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">

    <link rel="stylesheet" href="css/jquery.fancybox.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">

    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/style1.css">

     <!-- Font Awesome -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    
    <!-- Customized Bootstrap Stylesheet -->
    <link href="./mytp/coursetp/css/style.css" rel="stylesheet">
    
    <style>
        body
    {
      font-family: Myanmar3;
    }
    
        table {

width: 70%;
border-collapse: collapse;
background-color: wheat;
margin-left: 15%;
margin-top: 20px;
}

table th
{
text-align: center;
}

table, th, td {
border: 1px solid black;
}
th, td {
padding: 8px;
text-align: left;
}
input[type="text"] {
width: 100%;
box-sizing: border-box;
}
.multi-line {
display: flex;
flex-direction: column;

}
.multi-line div {
border-bottom: 1px solid black; /* Border between lines */
padding: 4px; /* Padding inside each line */
}
.multi-line2 {
display: relative;
flex-direction: column;

}
.multi-line2 div {
border-bottom: 1px solid black; /* Border between lines */
padding: 8px; /* Padding inside each line */
}

.mycontainer {
max-width: 600px;
margin: 0 auto;
background: greenyellow;
padding: 20px;
border-radius: 8px;
box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
label {
display: block;
margin-bottom: 8px;
font-weight: bold;
color: #333;
}
input[type="date"],
input[type="checkbox"] {
margin-bottom: 10px;
}
input[type="date"] {
width: 100%;
padding: 10px;
border: 1px solid #ccc;
border-radius: 4px;
box-sizing: border-box;
}
.checkbox-group {
margin-bottom: 20px;
}
.checkbox-group input[type="checkbox"] {
margin-right: 8px;
}
.checkbox-group label {
display: inline;
font-weight: normal;
color: #555;
}
    </style>

  </head>
<?php
  if($mm != "")
  {
?>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
  
  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>
   
    
    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">
      
      <div class="container-fluid" style="font-size: 1.6em; padding: 0; font-weight: bold;">
        <div class="d-flex align-items-center">
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS</a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">                
                <li><a href="./familyhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >ကျောင်းသား အချက်အလက်</a></li>
                <li><a href="./familytr.php" style="color:#004d00;">အတန်းပိုင် ဆရာ/ဆရာမ အချက်အလက်</a></li>

                <?php
                    if($fmusername!=null)
                    {
                ?>                
                <li><a href="./php/famlogout.php" style="color:#004d00;">အကောင့်ထွက်မည်</a></li>
                <?php
                    }
                ?>
              </ul>
            </nav>
          </div>
          
        </div>
      </div>
      
    </header>

    <div class="intro-section" id="home-section" style="background-color: rgba(121, 113, 234, 0.5);">        
    </div>   
    <div class="container-fluid py-5" style="background-color: rgba(121, 113, 234, 0.5);">
    <?php
            $conn = new mysqli("localhost", "root", "root", "highrise");

            $stuusername = "";

            $selectstu = "select stuusername from familyaccount where fmusername='$fmusername'";
            $res = $conn->query($selectstu);
            if($r = $res->fetch_array())
            {
                $stuusername = $r[0];
            }        

            $selectAll = "SELECT * from studentdetails,studentfather,studentmother WHERE studentdetails.stuusername=studentfather.stuusername and studentdetails.stuusername=studentmother.stuusername and studentdetails.stuusername='$stuusername'";
            $result1 = $conn->query($selectAll);
            if($result1->num_rows>0)
            {
                while($r = $result1->fetch_array())
                {
    ?>       
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> ကျောင်းသား အချက်အလက် အပြည့်အစုံ </th>
                </tr>
                <tr>
                    <th> ပညာသင်ခွင့်တောင်းသူ </th>
                    <th> ကျောင်းသား/ကျောင်းသူ </th>
                    <th> အဘ </th>
                    <th> အမိ </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="multi-line">
                        <div> အမည်(မြန်မာ) </div>
                        <div> အမည်(English) </div>
                    </td>
                <td class="multi-line2">
                    <div><?php echo $r[1]; ?></div>
                    <div><?php echo $r[2]; ?></div>
                </td>
                    <td class="multi-line2">
                    <div><?php echo $r[16]; ?></div>
                    <div><?php echo $r[17]; ?></div>
                </td>
                    <td class="multi-line2">
                    <div><?php echo $r[26]; ?></div>
                    <div><?php echo $r[27]; ?></div>
                </td>
                </tr>
                <tr>
                    <td> လူမျိုး </td>
                    <td><?php echo $r[3]; ?></td>
                    <td><?php echo $r[19]; ?></td>
                    <td><?php echo $r[29]; ?></td>
                </tr>
                <tr>
                    <td> ကိုးကွယ်သည့်ဘာသာ </td>
                    <td><?php echo $r[4]; ?></td>
                    <td><?php echo $r[20]; ?></td>
                    <td><?php echo $r[30]; ?></td>
                </tr>
                <tr>
                    <td> မွေးဖွားရာဇာတိ </td>
                    <td><?php echo $r[5]; ?></td>
                    <td><?php echo $r[21]; ?></td>
                    <td><?php echo $r[31]; ?></td>
                </tr>
                <tr>
                    <td> မြို့နယ်/ပြည်နယ်/တိုင်း </td>
                    <td><?php echo $r[6]; ?></td>
                    <td><?php echo $r[22]; ?></td>
                    <td><?php echo $r[32]; ?></td>
                </tr>
                <tr>
                    <td> မှတ်ပုံတင်အမှတ် </td>
                    <td><?php echo $r[7]; ?></td>
                    <td><?php echo $r[23]; ?></td>
                    <td><?php echo $r[33]; ?></td>
                </tr>
                <tr>
                    <td> မွေးသက္ကရာဇ် </td>
                    <td><?php echo $r[8]; ?></td>
                    <td colspan="2"><label for="comments">Email:Addressနှင့် ကျောင်းသား/သူကိုင်ဆောင်သည့်ဖုန်းနံပါတ်</label><br>
                    <?php echo $r[9]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td> သွေးအုပ်စု </td>
                    <td>
                    <?php echo $r[10]; ?>
                    </td>
                <td colspan="2"><label for="comments">တက္ကသိုလိ ဝင်တန်း စာမေးပွဲအောင်မြင်သည့်</label><br>
                <?php echo $r[11]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">အဖ အုပ်ထိန်းသူ၏ အလုပ်အကိုင်/ရာထူးဌာန/လိပ်စာအပြည့်အစုံ</label><br>
                    <?php echo $r[24]; ?><br>
                    </td>
                    <td colspan="2"><label for="comments">အမြဲတမ်းနေထိုင်သည့် လိပ်စာအပြည့်အစုံ</label><br>
                    <?php echo $r[12]; ?></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">တက်ရောက်နေသည့်အတန်း</label><br>
                    <?php echo $r[14]; ?><br>
                    </td>                    
                </tr>

            </tbody>
        </table> 
    <?php
                }
            }
    ?>

    <h3 style="text-align: center; margin-top: 3%;"> Module Result များ </h3>
    <?php
      $selectrc = "select * from moduleresult where stuusername='$stuusername'";
      $rcres = $conn->query($selectrc);
      if($rcres->num_rows)
      {
        while($r = $rcres->fetch_array())
        {
    ?>
    <table>
      <tr>
        <td> <?php echo $r[3]." module result"?> </td>
        <td><a href="<?php echo $r[2]; ?>" download> <?php echo $r[1]; ?></a> </td>
      </tr>
    </table>
    <?php
        }
      }
    ?>
    </div>
    <footer class="footer-section bg-white">
      <div class="container">
        <div class="row">
            <h3>High Rise SIS အကြောင်း</h3>
            <p>High rise sis တွင် ဆရာမ ကျောင်းသား အုပ်ထိန်းသူ အပိုင်းကဏ္ဍများပါဝင်ပြီး တခုချင်းစီကို အသေးစိတ် ကြည့်ရှုလေ့လာနိုင်ပါသည်။ course များကိုလဲ လွယ်ကူစွာရှာဖွေနိုင်မည့်အပြင် ကျောင်းသားများ အတန်းတက်ရာတွင်လဲ ခက်ခဲမှုမရှိ ကောင်းစွာ သင်ကြားနိုင်ရန် ရည်ရွယ်ပါသည်။</p>
        </div>

        <div class="row pt-5 mt-5 text-center">
          <div class="col-md-12">
            <div class="border-top pt-5">
            <p>
        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        Copyright &copy;<script>document.write(new Date().getFullYear());</script> High Rise SIS, All rights reserved | This template is made with by <a href="https://colorlib.com" target="_blank" >Colorlib</a>
        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
      </p>
            </div>
          </div>
          
        </div>
      </div>
    </footer>

  
    
  </div> <!-- .site-wrap -->

  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/jquery.countdown.min.js"></script>
  <script src="js/bootstrap-datepicker.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/jquery.sticky.js"></script>

  
  <script src="js/main.js"></script>
    
</body>
<?php
  }
  else if($en !="")
  {
?>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
  
  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>
   
    
    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">
      
      <div class="container-fluid" style="font-size: 1.6em; padding: 0; font-weight: bold;">
        <div class="d-flex align-items-center">
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS</a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">                
                <li><a href="./familyhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >Student Details</a></li>
                <li><a href="./familytr.php" style="color:#004d00;">Teacher Details</a></li>

                <?php
                    if($fmusername!=null)
                    {
                ?>                
                <li><a href="./php/famlogout.php" style="color:#004d00;">Logout</a></li>
                <?php
                    }
                ?>
              </ul>
            </nav>
          </div>
          
        </div>
      </div>
      
    </header>

    <div class="intro-section" id="home-section" style="background-color: rgba(121, 113, 234, 0.5);">        
    </div>   
    <div class="container-fluid py-5" style="background-color: rgba(121, 113, 234, 0.5);">
    <?php
            $conn = new mysqli("localhost", "root", "root", "highrise");

            $stuusername = "";

            $selectstu = "select stuusername from familyaccount where fmusername='$fmusername'";
            $res = $conn->query($selectstu);
            if($r = $res->fetch_array())
            {
                $stuusername = $r[0];
            }        

            $selectAll = "SELECT * from studentdetails,studentfather,studentmother WHERE studentdetails.stuusername=studentfather.stuusername and studentdetails.stuusername=studentmother.stuusername and studentdetails.stuusername='$stuusername'";
            $result1 = $conn->query($selectAll);
            if($result1->num_rows>0)
            {
                while($r = $result1->fetch_array())
                {
    ?>       
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> Student Detail </th>
                </tr>
                <tr>
                    <th> Applier </th>
                    <th> Student </th>
                    <th> Father </th>
                    <th> Mother </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="multi-line">
                        <div> Name(Myanmar) </div>
                        <div> Name(English) </div>
                    </td>
                <td class="multi-line2">
                    <div><?php echo $r[1]; ?></div>
                    <div><?php echo $r[2]; ?></div>
                </td>
                    <td class="multi-line2">
                    <div><?php echo $r[16]; ?></div>
                    <div><?php echo $r[17]; ?></div>
                </td>
                    <td class="multi-line2">
                    <div><?php echo $r[26]; ?></div>
                    <div><?php echo $r[27]; ?></div>
                </td>
                </tr>
                <tr>
                    <td> Nationality </td>
                    <td><?php echo $r[3]; ?></td>
                    <td><?php echo $r[19]; ?></td>
                    <td><?php echo $r[29]; ?></td>
                </tr>
                <tr>
                    <td> Religion </td>
                    <td><?php echo $r[4]; ?></td>
                    <td><?php echo $r[20]; ?></td>
                    <td><?php echo $r[30]; ?></td>
                </tr>
                <tr>
                    <td> Birth-Place </td>
                    <td><?php echo $r[5]; ?></td>
                    <td><?php echo $r[21]; ?></td>
                    <td><?php echo $r[31]; ?></td>
                </tr>
                <tr>
                    <td> Region/State </td>
                    <td><?php echo $r[6]; ?></td>
                    <td><?php echo $r[22]; ?></td>
                    <td><?php echo $r[32]; ?></td>
                </tr>
                <tr>
                    <td> National Registration Number </td>
                    <td><?php echo $r[7]; ?></td>
                    <td><?php echo $r[23]; ?></td>
                    <td><?php echo $r[33]; ?></td>
                </tr>
                <tr>
                    <td> Birth-Date </td>
                    <td><?php echo $r[8]; ?></td>
                    <td colspan="2"><label for="comments">Email:Address & Phone number</label><br>
                    <?php echo $r[9]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td> Blood Type </td>
                    <td>
                    <?php echo $r[10]; ?>
                    </td>
                <td colspan="2"><label for="comments">Matriculation Exam's Details</label><br>
                <?php echo $r[11]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">Father's Occupation/Position/Full Address</label><br>
                    <?php echo $r[24]; ?><br>
                    </td>
                    <td colspan="2"><label for="comments">Full Address</label><br>
                    <?php echo $r[12]; ?></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">Semester</label><br>
                    <?php echo $r[14]; ?><br>
                    </td>                    
                </tr>

            </tbody>
        </table> 
    <?php
                }
            }
    ?>

    <h3 style="text-align: center; margin-top: 3%;"> Module Results </h3>
    <?php
      $selectrc = "select * from moduleresult where stuusername='$stuusername'";
      $rcres = $conn->query($selectrc);
      if($rcres->num_rows)
      {
        while($r = $rcres->fetch_array())
        {
    ?>
    <table>
      <tr>
        <td> <?php echo $r[3]." module result"?> </td>
        <td><a href="<?php echo $r[2]; ?>" download> <?php echo $r[1]; ?></a> </td>
      </tr>
    </table>
    <?php
        }
      }
    ?>
    </div>
    <footer class="footer-section bg-white">
      <div class="container">
        <div class="row">
            <h3>About High Rise SIS</h3>
            <p>This high rise sis includes teacher, student, Guardian sections, each of which can be viewed in detail.  In addition to making it easy to search for courses, we aim to teach students well without any difficulty in attending classes.</p>
        </div>

        <div class="row pt-5 mt-5 text-center">
          <div class="col-md-12">
            <div class="border-top pt-5">
            <p>
        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        Copyright &copy;<script>document.write(new Date().getFullYear());</script> High Rise SIS, All rights reserved | This template is made with by <a href="https://colorlib.com" target="_blank" >Colorlib</a>
        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
      </p>
            </div>
          </div>
          
        </div>
      </div>
    </footer>

  
    
  </div> <!-- .site-wrap -->

  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/jquery.countdown.min.js"></script>
  <script src="js/bootstrap-datepicker.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/jquery.sticky.js"></script>

  
  <script src="js/main.js"></script>
    
</body>
<?php
  }
?>
</html>
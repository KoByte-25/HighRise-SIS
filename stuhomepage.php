<?php
  session_start();

  $stuusername = $_SESSION["stuusername"];

  $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
  $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <title>High Rise SIS</title>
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
    
    .container1 {
            width: 35%;
            max-width: 650px;
            margin: 0 auto;
            padding: 20px;
            background-color: #dcedc8; /* Light green color for the container */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: #388e3c; /* Darker green for the title */
        }

        .results-table {
            
            width: 100%; /* Full width within the container */
            border-collapse: collapse; /* Removes space between cells */
        }

        .results-table th, .results-table td {
            padding: 10px;
            text-align: left;
        }

        .results-table th {
            background-color: #c8e6c9; /* Slightly darker green for header */
            color: #2e7d32; /* Dark green for text in header */
        }

        .results-table td {
            background-color: #f1f8e9; /* Very light green for table rows */
        }

        .results-table td a {
            color: #1e88e5; /* Blue color for links */
            text-decoration: none;
        }

        .results-table td a:hover {
            text-decoration: underline;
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
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">                
                <li><a href="./stuhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >ကျောင်းသား/သူ</a></li>
                <?php
                    if($stuusername!=null)
                    {
                ?>                
                <li><a href="./php/stulogout.php" style="color:#004d00;">အကောင့်ထွက်မည်</a></li>
                <?php
                    }
                ?>
              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <a href="./studentdetails.php?" 
                    style=" margin-left: 12.5%;
                            margin-bottom: 1%;
                            display: inline-block;
                            padding: 15px 30px;
                            font-size: 15px;
                            color: #fff;
                            text-align: center;
                            text-decoration: none;
                            border-radius: 25px;
                            background: linear-gradient(135deg, #6a11cb, #2575fc);
                            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                            transition: background 0.3s ease, transform 0.2s ease;"
                    onmouseover="this.style.background='linear-gradient(135deg, #2575fc, #6a11cb)'; this.style.transform='translateY(-10px)';" 
                    onmouseout="this.style.background='linear-gradient(135deg, #6a11cb, #2575fc)'; this.style.transform='translateY(0)';">
                ကျောင်းသား အချက်အလက်
                </a>
              </ul>
            </nav>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span class="icon-menu h3"></span></a>
          </div>
          
        </div>
      </div>
      
    </header>

    <div class="intro-section" id="home-section" style="background-color: rgba(121, 113, 234, 0.5);">        
    </div>

    <!-- Courses Start -->
    <div class="container-fluid py-5" style="background-color: rgba(121, 113, 234, 0.5);">
    <?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course, enrollment, studentaccount where TeacherAccount.trusername = course.trusername and course.cid=enrollment.cid and studentaccount.stuusername=enrollment.stuusername and studentaccount.stuusername='$stuusername';";

        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            

    ?>   
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h2 class="display-6"> <?php echo $stuusername; ?>ကို ထည့်သွင်းထားသော course များ </h2>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                    while($r = $result->fetch_array())
                    {
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <a class="courses-list-item position-relative d-block overflow-hidden mb-2" href="./coursedetails.php?cid=<?php echo $r[3]; ?>">
                            <img class="" width="400" height="300" src="<?php echo $r[5]; ?>" alt="">
                            <div class="courses-text">
                                <h4 class="text-center text-white px-3"> <?php echo $r[1] . " - " . $r[2]; ?></h4>
                                <div class="border-top w-100 mt-3">
                                    <div class="d-flex justify-content-between p-4">
                                        <span class="text-white"><i class="fa fa-user-graduate mr-2"></i>
                                        <?php 
                                          echo $r[4] . ". " . $r[0];
                                        ?></span>
                                        <span class="text-white"><i class="fa fa-user mr-2"></i>                                      
                                        <?php
                                          $ps = "select * from enrollment where cid =" . $r[3];
                                          $pr = $conn->query($ps);
                                          echo $pr->num_rows;
                                        ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php
                    }
                ?>                            
            </div>
        </div>
    <?php
        }
        else
        {
    ?>
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h1 class="display-6"> <?php echo $stuusername; ?>သည် မည်သည့် course တွင်မှ မပါဝင်ပါ။ </h1>                        
                    </div>
                </div>                
            </div>
        </div>
    <?php
        }
    ?>    
    
    <h1 class="title">Module Result များ</h1>    <?php
      $selectrc = "select * from moduleresult where stuusername='$stuusername'";
      $rcres = $conn->query($selectrc);
      if($rcres->num_rows)
      {
        while($r = $rcres->fetch_array())
        {
    ?>
    <div class="container1">
        
        <table class="results-table">
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>ဒေါင်းလုဒ်လင့်ခ်</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $r[3]." module result"?></td>
                    <td><a href="<?php echo $r[2]; ?>" download> <?php echo $r[1]; ?></a></td>
                </tr>                
                <!-- Add more rows as needed -->
            </tbody>
        </table>
    </div>
    
    <?php
        }
      }
    ?>
    <!-- Courses End -->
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
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">                
                <li><a href="./stuhomepage.php" style="border-bottom: 1px solid black;color:#004d00;" >Student</a></li>
                <?php
                    if($stuusername!=null)
                    {
                ?>                
                <li><a href="./php/stulogout.php" style="color:#004d00;">Logout</a></li>
                <?php
                    }
                ?>
              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <a href="./studentdetails.php" 
                    style=" margin-left: 12.5%;
                            margin-bottom: 1%;
                            display: inline-block;
                            padding: 15px 30px;
                            font-size: 18px;
                            color: #fff;
                            text-align: center;
                            text-decoration: none;
                            border-radius: 25px;
                            background: linear-gradient(135deg, #6a11cb, #2575fc);
                            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                            transition: background 0.3s ease, transform 0.2s ease;"
                    onmouseover="this.style.background='linear-gradient(135deg, #2575fc, #6a11cb)'; this.style.transform='translateY(-10px)';" 
                    onmouseout="this.style.background='linear-gradient(135deg, #6a11cb, #2575fc)'; this.style.transform='translateY(0)';">
                Student Details
                </a>
              </ul>
            </nav>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span class="icon-menu h3"></span></a>
          </div>
          
        </div>
      </div>
      
    </header>

    <div class="intro-section" id="home-section" style="background-color: rgba(121, 113, 234, 0.5);">        
    </div>

    <!-- Courses Start -->
    <div class="container-fluid py-5" style="background-color: rgba(121, 113, 234, 0.5);">
    <?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course, enrollment, studentaccount where TeacherAccount.trusername = course.trusername and course.cid=enrollment.cid and studentaccount.stuusername=enrollment.stuusername and studentaccount.stuusername='$stuusername';";

        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            

    ?>   
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h2 class="display-6"> Courses that were enrolled for <?php echo $stuusername;?> </h2>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                    while($r = $result->fetch_array())
                    {
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <a class="courses-list-item position-relative d-block overflow-hidden mb-2" href="./coursedetails.php?cid=<?php echo $r[3]; ?>">
                            <img class="" width="400" height="300" src="<?php echo $r[5]; ?>" alt="">
                            <div class="courses-text">
                                <h4 class="text-center text-white px-3"> <?php echo $r[1] . " - " . $r[2]; ?></h4>
                                <div class="border-top w-100 mt-3">
                                    <div class="d-flex justify-content-between p-4">
                                        <span class="text-white"><i class="fa fa-user-graduate mr-2"></i>
                                        <?php 
                                          echo $r[4] . ". " . $r[0];
                                        ?></span>
                                        <span class="text-white"><i class="fa fa-user mr-2"></i>                                      
                                        <?php
                                          $ps = "select * from enrollment where cid =" . $r[3];
                                          $pr = $conn->query($ps);
                                          echo $pr->num_rows;
                                        ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php
                    }
                ?>                            
            </div>
        </div>
    <?php
        }
        else
        {
    ?>
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h1 class="display-6"> There is no course that was enrolled for <?php echo $stuusername; ?> </h1>                        
                    </div>
                </div>                
            </div>
        </div>
    <?php
        }
    ?>    
    <h1 class="title">Module Results</h1> 
    <?php
      $selectrc = "select * from moduleresult where stuusername='$stuusername'";
      $rcres = $conn->query($selectrc);
      if($rcres->num_rows)
      {
        while($r = $rcres->fetch_array())
        {
    ?>
    <div class="container1">
        
        <table class="results-table">
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>Download Links</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $r[3]." module result"?></td>
                    <td><a href="<?php echo $r[2]; ?>" download> <?php echo $r[1]; ?></a></td>
                </tr>                
                <!-- Add more rows as needed -->
            </tbody>
        </table>
    </div>
    <?php
        }
      }
    ?>
    
    <!-- Courses End -->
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
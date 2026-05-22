<?php
  session_start();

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
    
    table
      {
        margin-left: 35%;
        width: 500px;
      }
      th, td
      {
        width: 100px;
        height: 50px;
        padding: 10px;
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
          <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;"> 🏅High Rise SIS </a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="./HighRise.php" style="color:#004d00;">ကျောင်းသား/သူ</a></li>
                <li><a href="./trlogin.php" class="nav-link" style="color:#004d00;">ဆရာ/ဆရာမ</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">အုပ်ထိန်းသူ</a></li>
                <li><a href="./courses.php" style="border-bottom: 1px solid black; color:#004d00;">Course များ</a></li>

              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <li class="cta">
                
                </li>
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

  <form action="./courses.php" method="post" style="display: flex; box-shadow:10px 10px 10px black; border-radius: 100px; float: right; font-size: 1em;">
                    <select name="searchBy" style="border-top-left-radius: 100px; border-bottom-left-radius: 100px; ">
                      <option value="cname"> course နာမည် </option>
                      <option value="ccode"> course code </option>
                      <option value="trname"> ဆရာ/ဆရာမ နာမည် </option>
                      <option value="sem"> semester </option>
                    </select>           
                    <input type="text" name="searchkey" style="width: 200px;">
                    <button type="submit" name="searchCourse" style="width: 80px; padding: 10px; border-top-right-radius: 100px; border-bottom-right-radius: 100px;">ရှာမည်</button>
              </form>
  <?php
    if(isset($_POST["searchCourse"]))
    {
  ?>
    <?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $searchBy = isset($_POST["searchBy"])?trim($_POST["searchBy"]):"";
        $searchkey = isset($_POST["searchkey"])?trim($_POST["searchkey"]):"";

        $selectQuery = "";
        
        switch($searchBy)
        {
          case "cname": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.cname like '%$searchkey%'"; break;
          case "ccode": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.ccode like '%$searchkey%'"; break;
          case "trname": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.trusername like '%$searchkey%'"; break;
          case "sem": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.csem like '%$searchkey%'"; break;
        }

        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            

    ?>   
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h2 class="display-6"> ရှာတွေ့သော course များ </h2>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                    while($r = $result->fetch_array())
                    {
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <div class="courses-list-item position-relative d-block overflow-hidden mb-2">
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
                    </div>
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
                        <h1 class="display-6"> course ရှာမတွေ့ပါ </h1>                        
                    </div>
                </div>                
            </div>
        </div>
    <?php
        }
    ?>     
  <?php
    }
    else
    {
  ?>
  <?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername";
        

        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            

    ?>   
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h2 class="display-6"> တင်ထားသော course များ </h2>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                    while($r = $result->fetch_array())
                    {
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <div class="courses-list-item position-relative d-block overflow-hidden mb-2">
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
                      </div>
                    </div>
                <?php
                    }
                ?>                            
            </div>
        </div>
    <?php
        }
    ?>    
  <?php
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
          <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="./HighRise.php" style="color:#004d00;">Student</a></li>
                <li><a href="./trlogin.php" class="nav-link" style="color:#004d00;">Teacher</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">Guardian</a></li>
                <li><a href="./courses.php" style="border-bottom: 1px solid black; color:#004d00;">Courses</a></li>

              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <li class="cta">
                
                </li>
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
  <form action="./courses.php" method="post" style="display: flex; box-shadow:10px 10px 10px black; border-radius: 100px; font-size: 1em; float: right;">
                    <select name="searchBy" style="border-top-left-radius: 100px; border-bottom-left-radius: 100px; ">
                      <option value="cname"> Course name </option>
                      <option value="ccode"> Course code </option>
                      <option value="trname"> Teacher name </option>
                      <option value="sem"> Semester </option>
                    </select>           
                    <input type="text" name="searchkey" style="width: 200px;">
                    <button type="submit" name="searchCourse" style="width: 80px; padding: 10px; border-top-right-radius: 100px; border-bottom-right-radius: 100px;">Search</button>
              </form>
  <?php
    if(isset($_POST["searchCourse"]))
    {
  ?>
    <?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $searchBy = isset($_POST["searchBy"])?trim($_POST["searchBy"]):"";
        $searchkey = isset($_POST["searchkey"])?trim($_POST["searchkey"]):"";

        $selectQuery = "";
        
        switch($searchBy)
        {
          case "cname": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.cname like '%$searchkey%'"; break;
          case "ccode": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.ccode like '%$searchkey%'"; break;
          case "trname": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.trusername like '%$searchkey%'"; break;
          case "sem": $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername and course.csem like '%$searchkey%'"; break;
        }

        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            

    ?>   
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h2 class="display-6"> Courses </h2>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                    while($r = $result->fetch_array())
                    {
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <div class="courses-list-item position-relative d-block overflow-hidden mb-2">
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
                    </div>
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
                        <h1 class="display-6"> There no course that aligned with your search key. </h1>                        
                    </div>
                </div>                
            </div>
        </div>
    <?php
        }
    ?>     
  <?php
    }
    else
    {
  ?>
  <?php
        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select teacheraccount.trfullname, course.ccode, course.cname, course.cid, teacheraccount.prefix, course.cphoto from TeacherAccount, course where teacheraccount.trusername=course.trusername";
        

        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
            

    ?>   
        <div class="container py-5">
            <div class="row mx-0 justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center position-relative mb-5">
                        <h2 class="display-6"> Posted courses </h2>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                    while($r = $result->fetch_array())
                    {
                ?>
                    <div class="col-lg-4 col-md-6 pb-4">
                        <div class="courses-list-item position-relative d-block overflow-hidden mb-2">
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
                      </div>
                    </div>
                <?php
                    }
                ?>                            
            </div>
        </div>
    <?php
        }
    ?>    
  <?php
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
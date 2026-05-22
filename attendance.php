<?php
  session_start();

  $trusername = isset($_SESSION["trusername"]) ? $_SESSION["trusername"] : "";
  $stuusername = isset($_SESSION["stuusername"]) ? $_SESSION["stuusername"] : "";

  $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
  $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

  $cid = $_GET["cid"];

  $conn = new mysqli("localhost", "root", "root", "highrise");

  if($_SERVER["REQUEST_METHOD"]=="POST")
  {
    if(isset($_POST["addAttendance"]))
    {      
      $errorMessage = "";

      $attDate = $_POST["attDate"];
      $students = explode(",",$_POST["students"]);
      $cid = $_POST["cid"];
      $attendStu = isset($_POST["attendStu"])?$_POST["attendStu"]:"";

      $ps = "Present";
      $as = "Absent";

      $selectDate = "select * from attendance where cid='$cid' and date='$attDate'";
      $dateResult = $conn->query($selectDate);
      if($dateResult->num_rows>0)
      {
        if($en!="")
        {
          $errorMessage = "The attendance data for this day already exists.";
        }
        if($mm!="")
        {
          $errorMessage = "ဤ ရက်စွဲအတွက် ကျောင်းခေါ်ချိန်များ ဖြည့်ပြီးသားဖြစ်ပါသည်။";
        }
      }
      else
      {
        foreach($students as $stu)
        {
          if(in_array($stu, $attendStu))
          {
            //echo $stu . " pre";
            $insertQuery = "insert into attendance(cid, stuusername, attend, date) values ($cid, '$stu', '$ps', '$attDate')";
            $conn -> query($insertQuery);
          }
          else
          {
            //echo $stu . " as";
            $insertQuery = "insert into attendance(cid, stuusername, attend, date) values ($cid, '$stu', '$as', '$attDate')";
            $conn -> query($insertQuery);   
          }
        }
      }



      
    }
  }
  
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
    
      .styled-table {
          border-collapse: collapse;
          margin: 25px 0;
          font-size: 18px;
          min-width: 400px;
          box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.5);
      }

      .styled-table thead tr {
          background-color: #009879;
          color: #ffffff;
          text-align: left;
      }

      .styled-table th,
      .styled-table td {
          padding: 12px 15px;
      }

      .styled-table tbody tr {
          border-bottom: 1px solid #dddddd;
      }

      .styled-table tbody tr:nth-of-type(even) {
          background-color: #454545;
          color: greenyellow;
      }

      .styled-table tbody tr:nth-of-type(odd) {
          background-color: #969696;
          color: greenyellow;
      }

      .styled-table tbody tr:last-of-type {
          border-bottom: 5px solid #009879;
      }

      .container1 {
            width: 100%;
            max-width: 350px;
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff; /* White background for the form container */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .title1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            color:#8e24aa; /* Dark green color for the title */
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
            color: #555;
        }

        .form-group input[type="date"] {
            width: 80%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        .checkbox-group {
            margin-top: 10px;
        }

        .checkbox-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
            color: #555;
        }

        .checkbox-group input[type="checkbox"] {
            margin-right: 10px;
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #8e24aa; /* Dark green background for the button */
            color: #fff; /* White text for the button */
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-group button:hover {
            background-color: #8e24aa;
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
                <?php
                    if($trusername!="")
                    {
                ?>
                <li><a href="./trhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >ဆရာ/ဆရာမ</a></li>
                <li><a href="./php/trlogout.php" style="color:#004d00;">အကောင့်ထွက်မည်</a></li>
                <?php
                    }
                    else if($stuusername!="")
                    {
                ?>
                <li><a href="./stuhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >ကျောင်းသား/သူ</a></li>                
                <li><a href="./php/stulogout.php" style="color:#004d00;" >အကောင့်ထွက်မည်</a></li>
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

    <?php
      $selectQuery = "select trfullname, ccode, cname, cid, prefix, cphoto, csem from TeacherAccount, course where TeacherAccount.trusername = course.trusername and course.cid = '$cid'";

      $result = $conn->query($selectQuery);
      if($result->num_rows > 0)
      {    
        while($r = $result->fetch_array())
        {
    ?>
    <!-- Detail Start -->
    <div class="container-fluid py-5" style="background-color: rgba(121, 113, 234, 0.5);">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-5">
                        <div class="section-title position-relative mb-5">
                            <h1 class="d-inline-block position-relative text-secondary text-uppercase pb-2"><?php echo $r[6]; ?></h1>
                            <h1 class="display-4"><?php echo $r[1] ." ". $r[2]; ?></h1>
                        </div>
                        <img class="img-fluid rounded w-100 mb-4" src="<?php echo $r[5]; ?>" alt="Image">                        
                    </div>

                    <h2 class="mb-3">ဤ course တွေ တင်ထားသော attendance များ</h2>
                    <?php
                      $selectAttDate = "select date from attendance where cid='$cid' group by date";
                      $dateRes = $conn->query($selectAttDate);
                      while($d = $dateRes->fetch_array())
                      {                        
                    ?>
                        <table class="styled-table">
                          <thead>
                            <tr>
                              <th colspan="2">
                              <span style="float: right; padding-top: 0; margin-top: 0;"> 
                                  <a href="./php/deleteatt.php?date=<?php echo $d[0]; ?>&cid=<?php echo $cid; ?>" style="text-decoration: none; color: red; font-size: 2em;"> 
                                    <i class="fas fa-times"> </i>
                                  </a> 
                                </span>
                              </th>
                            </tr>
                            <tr>
                              <th colspan="2" style="text-align: center; border-bottom: 1px solid black;"> <?php echo $d[0]; ?></th>
                            </tr>
                            <tr>
                              <th style="border-right: 1px solid black;"> နာမည် </th>
                              <th> တက်ရောက်မှု </th>
                            </tr>
                          </thead>
                          <tbody>
                        <?php
                          $selectAttendStudent = "select * from attendance where cid='$cid' and date='". $d[0] ."'";
                          $attendStudentResult = $conn->query($selectAttendStudent);
                          while($astu = $attendStudentResult->fetch_array())
                          {
                        ?>
                        <?php
                          if($astu[3]=="Absent")
                          {
                        ?>
                          <tr style="color: red;">
                            <td style="border-right: 1px solid black;"> 
                              <?php 
                                $ssfn = "select stufullname from studentaccount where stuusername='". $astu[2] ."'";
                                $sfnres = $conn->query($ssfn); 
                                if($sfn = $sfnres->fetch_array()) 
                                {
                                  echo $sfn[0];
                                }
                              ?> 
                            </td>
                            <td> <?php echo $astu[3]; ?> </td>
                          </tr>
                        <?php
                          }
                          else
                          {
                        ?>
                          <tr>
                            <td style="border-right: 1px solid black;"> 
                              <?php 
                                $ssfn = "select stufullname from studentaccount where stuusername='". $astu[2] ."'";
                                $sfnres = $conn->query($ssfn); 
                                if($sfn = $sfnres->fetch_array()) 
                                {
                                  echo $sfn[0];
                                }
                              ?> 
                            </td>
                            <td> <?php echo $astu[3]; ?> </td>
                          </tr>
                        <?php
                          }
                          }
                        ?>
                          </tbody>
                        </table>
                    <?php
                      }
                    ?>
                
                
               </div>

               

                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="bg-primary mb-5 py-3">
                        <h3 class="text-white py-3 px-4 m-0">Course Features</h3>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">သင်ကြားသူ</h6>
                            <h6 class="text-white my-3">
                              <?php 
                              echo $r[4] . ". " . $r[0];
                              ?></h6>
                        </div>
                        
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3"><a href="./coursedetails.php?cid=<?php echo $r[3]; ?>" style="color: white;">သင်ခန်းစာများ</a></h6>
                            <h6 class="text-white my-3">
                              <?php
                                $lectureSelect1 = "select * from lecture where cid = '$cid'";
                                $lr = $conn->query($lectureSelect1);
                                echo $lr->num_rows;
                              ?>
                            </h6>
                        </div>         
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3"><a href="./participants.php?cid=<?php echo $r[3]; ?>" style="color: white;">ကျောင်းသား/သူများ</a></h6>
                            <h6 class="text-white my-3">
                            <?php
                              $ps = "select * from enrollment where cid = '$cid'";
                              $pr = $conn->query($ps);
                              echo $pr->num_rows;
                              ?>
                            </h6>
                        </div>
                        <div class="d-flex justify-content-between px-4">
                            <h6 class="text-white my-3"><a href="./marks.php?cid=<?php echo $r[3]; ?>" style="color: white;">အမှတ်များ</a></h6>
                            <h6 class="text-white my-3">
                            <?php
                              $ms = "select * from marks where cid = '$cid'";
                              $mr = $conn->query($ms);
                              echo $mr->num_rows;
                              ?>
                            </h6>
                        </div>
                        <?php
                        if($trusername!="")
                        {
                        ?>
                        <div class="d-flex justify-content-between border-top px-4">
                            <h6 class="text-white my-3"><a href="./attendance.php?cid=<?php echo $r[3]; ?>" style="color: white;">ကျောင်းခေါ်ချိန်</a></h6>                            
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="mb-5">
                    <?php
                if($trusername!="")
                {
                  $selectStudent = "select * from enrollment where cid=$cid";

                  $students = [];

                  $studentResult = $conn->query($selectStudent);
                  

                ?>
                        <div class="container1">
                        <h1 class="title1">ကျောင်းခေါ်ချိန် အချက်အလက်များဖြည့်ပါ</h1>
                        <form action="" method="post">
                            <div class="form-group">
                                <label for="attendanceDate">ရက်စွဲ</label>
                                <input type="date" id="attendanceDate" name="attDate" required>
                            </div>
                            <div class="checkbox-group">
                                <label>အတန်းတက်ရောက်သော ကျောင်းသားများအား ရွေးချယ်ပါ</label>
                                <br>
                          
                <?Php
                  while($stu = $studentResult->fetch_array())
                  {
                    $students[] = $stu[2];
                ?>
                <label><input type="checkbox" name="attendStu[]" value="<?php echo $stu[2]; ?>" style="margin-left: 0;"><?php $selectStuFN = "select stufullname from studentaccount where stuusername='". $stu[2] ."'"; $stufnres = $conn->query($selectStuFN); if($stufn = $stufnres->fetch_array()) {echo $stufn[0];}?></label>
                <?php
                  }
                ?>
                          </div>

                          <input type="hidden" name="cid" value="<?php echo $cid; ?>">
                          <input type="hidden" name="students" value="<?php echo implode(',',$students); ?>">                          
                          <p style="text-align: center; color: red;"> <?php echo isset($errorMessage)?$errorMessage:""; ?></p>
                          <div class="form-group">
                          <button type="submit" name="addAttendance">ကျောင်းခေါ်ချိန်ဖြည့်မည်</button>
                          </div>
                      </form>
                  </div>

                <?php                      
                }
                
                ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Detail End -->
    <?php
        }
      }
    ?>

    <footer class="footer-section bg-white">
      <div class="container">
        <div class="row">
            <h3>High Rise SIS အကြောင်း</h3>
            <p>LHigh rise sis တွင် ဆရာမ ကျောင်းသား အုပ်ထိန်းသူ အပိုင်းကဏ္ဍများပါဝင်ပြီး တခုချင်းစီကို အသေးစိတ် ကြည့်ရှုလေ့လာနိုင်ပါသည်။ course များကိုလဲ လွယ်ကူစွာရှာဖွေနိုင်မည့်အပြင် ကျောင်းသားများ အတန်းတက်ရာတွင်လဲ ခက်ခဲမှုမရှိ ကောင်းစွာ သင်ကြားနိုင်ရန် ရည်ရွယ်ပါသည်။</p>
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
                <?php
                    if($trusername!="")
                    {
                ?>
                <li><a href="./trhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >Teacher</a></li>
                <li><a href="./php/trlogout.php" style="color:#004d00;">Logout</a></li>
                <?php
                    }
                    else if($stuusername!="")
                    {
                ?>
                <li><a href="./stuhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >Student</a></li>                
                <li><a href="./php/stulogout.php" style="color:#004d00;">Logout</a></li>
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

    <?php
      $selectQuery = "select trfullname, ccode, cname, cid, prefix, cphoto, csem from TeacherAccount, course where TeacherAccount.trusername = course.trusername and course.cid = '$cid'";

      $result = $conn->query($selectQuery);
      if($result->num_rows > 0)
      {    
        while($r = $result->fetch_array())
        {
    ?>
    <!-- Detail Start -->
    <div class="container-fluid py-5" style="background-color: rgba(121, 113, 234, 0.5);">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-5">
                        <div class="section-title position-relative mb-5">
                            <h1 class="d-inline-block position-relative text-secondary text-uppercase pb-2"><?php echo $r[6]; ?></h1>
                            <h1 class="display-4"><?php echo $r[1] ." ". $r[2]; ?></h1>
                        </div>
                        <img class="img-fluid rounded w-100 mb-4" src="<?php echo $r[5]; ?>" alt="Image">                        
                    </div>

                    <h2 class="mb-3">Attendance</h2>
                    <?php
                      $selectAttDate = "select date from attendance where cid='$cid' group by date";
                      $dateRes = $conn->query($selectAttDate);
                      while($d = $dateRes->fetch_array())
                      {                        
                    ?>
                        <table class="styled-table">
                          <thead>
                            <tr>
                              <th colspan="2">
                              <span style="float: right; padding-top: 0; margin-top: 0;"> 
                                  <a href="./php/deleteatt.php?date=<?php echo $d[0]; ?>&cid=<?php echo $cid; ?>" style="text-decoration: none; color: red; font-size: 2em;"> 
                                    <i class="fas fa-times"> </i>
                                  </a> 
                                </span>
                              </th>
                            </tr>
                            <tr>
                              <th colspan="2" style="text-align: center; border-bottom: 1px solid black;"> <?php echo $d[0]; ?></th>
                            </tr>
                            <tr>
                              <th style="border-right: 1px solid black;"> Name </th>
                              <th> Attend </th>
                            </tr>
                          </thead>
                          <tbody>
                        <?php
                          $selectAttendStudent = "select * from attendance where cid='$cid' and date='". $d[0] ."'";
                          $attendStudentResult = $conn->query($selectAttendStudent);
                          while($astu = $attendStudentResult->fetch_array())
                          {
                        ?>
                        <?php
                          if($astu[3]=="Absent")
                          {
                        ?>
                          <tr style="color: red;">
                            <td style="border-right: 1px solid black;"> 
                              <?php 
                                $ssfn = "select stufullname from studentaccount where stuusername='". $astu[2] ."'";
                                $sfnres = $conn->query($ssfn); 
                                if($sfn = $sfnres->fetch_array()) 
                                {
                                  echo $sfn[0];
                                }
                              ?> 
                            </td>
                            <td> <?php echo $astu[3]; ?> </td>
                          </tr>
                        <?php
                          }
                          else
                          {
                        ?>
                          <tr>
                            <td style="border-right: 1px solid black;"> 
                              <?php 
                                $ssfn = "select stufullname from studentaccount where stuusername='". $astu[2] ."'";
                                $sfnres = $conn->query($ssfn); 
                                if($sfn = $sfnres->fetch_array()) 
                                {
                                  echo $sfn[0];
                                }
                              ?> 
                            </td>
                            <td> <?php echo $astu[3]; ?> </td>
                          </tr>
                        <?php
                          }
                          }
                        ?>
                          </tbody>
                        </table>
                    <?php
                      }
                    ?>
                
                
               </div>

               

                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="bg-primary mb-5 py-3">
                        <h3 class="text-white py-3 px-4 m-0">Course Features</h3>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">Instructor</h6>
                            <h6 class="text-white my-3">
                              <?php 
                              echo $r[4] . ". " . $r[0];
                              ?></h6>
                        </div>
                        
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3"><a href="./coursedetails.php?cid=<?php echo $r[3]; ?>" style="color: white;">Lectures</a></h6>
                            <h6 class="text-white my-3">
                              <?php
                                $lectureSelect1 = "select * from lecture where cid = '$cid'";
                                $lr = $conn->query($lectureSelect1);
                                echo $lr->num_rows;
                              ?>
                            </h6>
                        </div>         
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3"><a href="./participants.php?cid=<?php echo $r[3]; ?>" style="color: white;">participants</a></h6>
                            <h6 class="text-white my-3">
                            <?php
                              $ps = "select * from enrollment where cid = '$cid'";
                              $pr = $conn->query($ps);
                              echo $pr->num_rows;
                              ?>
                            </h6>
                        </div>
                        <div class="d-flex justify-content-between px-4">
                            <h6 class="text-white my-3"><a href="./marks.php?cid=<?php echo $r[3]; ?>" style="color: white;">Marks</a></h6>
                            <h6 class="text-white my-3">
                            <?php
                              $ms = "select * from marks where cid = '$cid'";
                              $mr = $conn->query($ms);
                              echo $mr->num_rows;
                              ?>
                            </h6>
                        </div>
                        <?php
                        if($trusername!="")
                        {
                        ?>
                        <div class="d-flex justify-content-between border-top px-4">
                            <h6 class="text-white my-3"><a href="./attendance.php?cid=<?php echo $r[3]; ?>" style="color: white;">Attendance</a></h6>                            
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="mb-5">
                    <?php
                if($trusername!="")
                {
                  $selectStudent = "select * from enrollment where cid=$cid";

                  $students = [];

                  $studentResult = $conn->query($selectStudent);
                  

                ?>
                        <div class="container1">
                        <h1 class="title1">Fill in Attendance data</h1>
                        <form action="" method="post">
                            <div class="form-group">
                                <label for="attendanceDate">Date</label>
                                <input type="date" id="attendanceDate" name="attDate" required>
                            </div>
                            <div class="checkbox-group">
                                <label>Choose attended students </label>
                                <br>
                          
                <?Php
                  while($stu = $studentResult->fetch_array())
                  {
                    $students[] = $stu[2];
                ?>
                <label><input type="checkbox" name="attendStu[]" value="<?php echo $stu[2]; ?>" style="margin-left: 0;"><?php $selectStuFN = "select stufullname from studentaccount where stuusername='". $stu[2] ."'"; $stufnres = $conn->query($selectStuFN); if($stufn = $stufnres->fetch_array()) {echo $stufn[0];}?></label>
                <?php
                  }
                ?>
                          </div>
                          <input type="hidden" name="cid" value="<?php echo $cid; ?>">
                          <input type="hidden" name="students" value="<?php echo implode(',',$students); ?>">                          
                          <p style="text-align: center; color: red;"> <?php echo isset($errorMessage)?$errorMessage:""; ?></p>
                          <div class="form-group">
                          <button type="submit" name="addAttendance">Add Attendance</button>
                          </div>
                      </form>
                  </div>

                <?php                      
                }
                
                ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Detail End -->
    <?php
        }
      }
    ?>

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
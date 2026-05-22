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
    if(isset($_POST["fileSubmit"]))
    {
      
      $lectureName = trim($_POST["lectureName"]);
      $lectureFileName = $_FILES["lectureFile"]["name"];
      $lectureFile = "files/lectures/" . $lectureFileName;

      $insertQuery = "insert into lecture(cid, lecturename, lecturefile, lecturefilename) values ($cid, '$lectureName', '$lectureFile', '$lectureFileName')";
      if($conn->query($insertQuery))
      {
        if(!file_exists($lectureFile))
        {
          move_uploaded_file($_FILES["lectureFile"]["tmp_name"], $lectureFile);
        }
      }
    }
  }

  if(isset($_POST["fileUpdate"]))
  {
      $lectureNameUpdate = trim($_POST["lectureNameUpdate"]);
      $lectureFileNameUpdate = $_FILES["lectureFileUpdate"]["name"];
      $lectureFileUpdate = "files/lectures/" . $lectureFileNameUpdate;
      $lidUpdate = $_POST["lid_update"];

      $updateQuery = "update lecture set lecturename='$lectureNameUpdate', lecturefile='$lectureFileUpdate', lecturefilename='$lectureFileNameUpdate' where lid=$lidUpdate";
      if($conn->query($updateQuery))
      {
        if(!file_exists($lectureFileUpdate))
        {
          move_uploaded_file($_FILES["lectureFileUpdate"]["tmp_name"], $lectureFileUpdate);
        }
      }
  }

  if(isset($_POST["delete"]))
  {
    $lid = $_POST["lid"];

    $deleteQuery = "delete from lecture where lid=$lid";
    $conn->query($deleteQuery);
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
    
    .container1 {
            width: 100%;
            margin: 20px auto;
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

        .lectures-list {
            display: flex;
            flex-direction: column;
            gap: 10px; /* Space between cards */
        }

        .lecture-card {
            background-color: #f1f8e9; /* Very light green for card background */
            border: 1px solid #c8e6c9; /* Slightly darker green border */
            border-radius: 8px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .lecture-title {
            font-size: 18px;
            color: #333;
            width: 50%;
        }

        .lecture-button
        {
            font-size: 18px;
            color: #fff;
        }

        .lecture-button input[type="submit"]{
          background-color:#388e3c;;          
          border: 1px solid #004d00;
          border-radius: 10%;
          color:#fff;
          
        }

        .lecture-link a {
            color: #1e88e5; /* Blue color for links */
            text-decoration: none;
        }

        .lecture-link a:hover {
            text-decoration: underline;
        }

        .container2 {
            width: 100%;
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff; /* White background for the form container */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .title2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: #388e3c; /* Dark green color for the title */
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

        .form-group input[type="file"] {
            display: block;
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-group input[type="file"]::file-selector-button {
            background-color: #388e3c; /* Dark green background for the file input button */
            color: #fff; /* White text for the file input button */
            border: none;
            border-radius: 4px;
            padding: 10px;
            cursor: pointer;
        }

        .form-group input[type="file"]::file-selector-button:hover {
            background-color: #2c6c2f; /* Darker green on hover */
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #388e3c; /* Dark green background for the submit button */
            color: #fff; /* White text for the submit button */
            font-size: 16px;
            cursor: pointer;
        }

        .form-group button:hover {
            background-color: #2c6c2f; /* Darker green on hover */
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
                    <div class="container1">
                        <h1 class="title">ဤ course တွေ တင်ထားသော သင်ခန်းစာများ</h1>

                    <?php
                      $lectureSelect = "select * from lecture where cid = '$cid'";

                      $lectureResult = $conn->query($lectureSelect);
                      if($lectureResult->num_rows > 0)
                      {    
                        while($lecture = $lectureResult->fetch_array())
                        {
                    ?>
                    <div class="lectures-list">
                      <div class="lecture-card">
                        <div class="lecture-title"><?php echo $lecture[2]; ?></div>
                        <div class="lecture-link"><a href="<?php echo $lecture[3]; ?>" download> Download </a></div>
                          <?php
                            if($trusername!="")
                            {
                          ?>
                        <div class="lecture-button">
                          <form action="" method="post">
                            <input type="hidden" name="lid" value="<?php echo $lecture[0]; ?>">
                            <input type="submit" name="edit" value="ပြင်မည်">
                            <input type="submit" name="delete" value="ဖျက်မည်">
                          </form>
                        </div>
                          <?php
                            }
                          ?>
                          </div>

                        </div>
                    <?php
                        }
                      }
                      else
                      {
                  ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0" style="border: none; background-color: transparent;"> 
                          ဤအတန်းတွင် သင်ခန်းစာများ မတင်ရသေးပါ။ <br> 
                          <?php 
                          if($trusername!="")
                          {
                          ?>
                          သင်ခန်းစာများကို တင်နိုင်ပါသည်။ 
                          <?php
                          }
                          else if($stuusername!="")
                          {
                          ?>
                          သို့သော်မကြာခင်တင်ပါလိမ့်မည်။
                          <?php
                          }
                          ?>
                        </li>
                  <?php
                      }
                  ?>
                
                
                </div>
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
                if(isset($_POST["edit"]))
                {
                  $lid = $_POST["lid"];

                    $selectFile = "select * from lecture where lid=$lid";
                    $fileResult = $conn->query($selectFile);
                    if($fileResult->num_rows > 0)
                    {
                      while($file = $fileResult->fetch_array())       
                      {
                ?>
                        
                        <div class="container2">
                            <h1 class="title2">သင်ခန်းစာ အချက်အလက်များဖြည့်ပါ </h1>
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="courseName">သင်ခန်းစာ အမည်</label>
                                    <input type="text" id="courseName" name="lectureNameUpdate" value="<?php echo $file[2]; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="courseFile">သင်ခန်းစာ ဖိုင်</label>
                                    <input type="file" id="courseFile" name="lectureFileUpdate" required>
                                </div>
                                <div class="form-group">
                                <input type="hidden" name="lid_update" value="<?php echo $file[0]; ?>">
                                    <button type="submit" name="fileUpdate">ပြင်မည်</button>
                                </div>
                            </form>
                        </div>
                <?php
                      }
                    }
                }
                else
                {
                ?>
                <div class="container2">
                    <h1 class="title2">သင်ခန်းစာ အချက်အလက်များဖြည့်ပါ </h1>
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="courseName">သင်ခန်းစာ နာမည်</label>
                            <input type="text" id="courseName" name="lectureName" required>
                        </div>
                        <div class="form-group">
                            <label for="courseFile">သင်ခန်းစာ ဖိုင်</label>
                            <input type="file" id="courseFile" name="lectureFile" required>
                        </div>
                        <div class="form-group">
                          <button type="submit" name="fileSubmit">တင်မည်</button>
                        </div>
                    </form>
                </div>
                <?php
                }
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
                    <div class="container1">
                        <h1 class="title">Lectures</h1>

                    <?php
                      $lectureSelect = "select * from lecture where cid = '$cid'";

                      $lectureResult = $conn->query($lectureSelect);
                      if($lectureResult->num_rows > 0)
                      {    
                        while($lecture = $lectureResult->fetch_array())
                        {
                    ?>
                    <div class="lectures-list">
                      <div class="lecture-card">
                        <div class="lecture-title"><?php echo $lecture[2]; ?></div>
                        <div class="lecture-link"><a href="<?php echo $lecture[3]; ?>" download> Download </a></div>
                          <?php
                            if($trusername!="")
                            {
                          ?>
                        <div class="lecture-button">
                          <form action="" method="post">
                            <input type="hidden" name="lid" value="<?php echo $lecture[0]; ?>">
                            <input type="submit" name="edit" value="Edit">
                            <input type="submit" name="delete" value="Delete">
                          </form>
                        </div>
                          <?php
                            }
                          ?>
                          </div>

                        </div>
                    <?php
                        }
                      }
                      else
                      {
                  ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0" style="border: none; background-color: transparent;"> 
                          There is no lecture in this course. <br> 
                          <?php 
                          if($trusername!="")
                          {
                          ?>
                          But you can post from post button.
                          <?php
                          }
                          else if($stuusername!="")
                          {
                          ?>
                          But come back here soon.
                          <?php
                          }
                          ?>
                        </li>
                  <?php
                      }
                  ?>
                
                
                </div>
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
                            <h6 class="text-white my-3"><a href="./participants.php?cid=<?php echo $r[3]; ?>" style="color: white;">Students</a></h6>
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
                if(isset($_POST["edit"]))
                {
                  $lid = $_POST["lid"];

                    $selectFile = "select * from lecture where lid=$lid";
                    $fileResult = $conn->query($selectFile);
                    if($fileResult->num_rows > 0)
                    {
                      while($file = $fileResult->fetch_array())       
                      {
                ?>
                        <div class="container2">
                            <h1 class="title2">Fill the lecture details </h1>
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="courseName">Lecture Name</label>
                                    <input type="text" id="courseName" name="lectureNameUpdate" value="<?php echo $file[2]; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="courseFile">Lecture File </label>
                                    <input type="file" id="courseFile" name="lectureFileUpdate" required>
                                </div>
                                <div class="form-group">
                                <input type="hidden" name="lid_update" value="<?php echo $file[0]; ?>">
                                    <button type="submit" name="fileUpdate">Edit</button>
                                </div>
                            </form>
                        </div>

                <?php
                      }
                    }
                }
                else
                {
                ?>
                <div class="container2">
                    <h1 class="title2">Fill in the lecture details </h1>
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="courseName">Lecture Name</label>
                            <input type="text" id="courseName" name="lectureName" required>
                        </div>
                        <div class="form-group">
                            <label for="courseFile">Lecture File </label>
                            <input type="file" id="courseFile" name="lectureFile" required>
                        </div>
                        <div class="form-group">
                        <input type="hidden" name="lid_update" value="<?php echo $file[0]; ?>">
                            <button type="submit" name="fileSubmit">Post</button>
                        </div>
                    </form>
                </div>
                <?php
                }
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
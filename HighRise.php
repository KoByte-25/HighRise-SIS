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

    <link rel="stylesheet" href="css/style.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <!-- Customized Bootstrap Stylesheet -->
    <link href="./mytp/coursetp/css/style.css" rel="stylesheet">

    <style>
      body
    {
      font-family: Myanmar3;
    }
    
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        
        
    }
    
    .login-form {
        background: #fff;
        padding: 2rem;
        border-radius: 30px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        width: 150%;
        max-width: 600px; /* Adjusted width for better grid layout */
        margin: 0 auto;
    }
    
    .login-form h1 {
        margin-bottom: 1.5rem;
        font-size: 1rem;
        color: #004d00; /* dark green for the heading */
        text-align: center;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* Two equal columns */
        gap: 1rem; /* Space between columns */
        margin-bottom: 1.5rem; /* Space below the form grid */
    }
    
    .input-group {
        position: relative;
    }
    
    .input-group i {
        position: absolute;
        top: 50%;
        left: 12px; /* Adjusted for smaller icon position */
        transform: translateY(-50%);
        color: #004d00; /* Dark green for the icons */
        font-size: 1rem; /* Adjusted for a smaller icon size */
    }
    .input-group p {
        position: absolute;
        top: 50%;
        left: 12px;
        position:relative;/* Adjusted for smaller icon position */
        text-align: center;
        transform: translateY(-50%);
        color: #004d00; /* Dark green for the icons */
        font-size: 1rem; /* Adjusted for a smaller icon size */
    }
    
    .input-group input {
        width: 100%;
        padding: 8px 12px 8px 0px; /* Reduced padding for a smaller input */
        border: 1px solid #d0f0c0; /* Light green border */
        border-radius: 4px; /* Smaller border radius */
        font-size: 0.875rem; /* Smaller font size */
        outline: none;
    }
    
    .input-group input:focus {
        border-color: #004d00; /* Dark green border on focus */
    }
    
    .myBtn
    {
      width: 136%;
      padding: 10px;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      text-align: center;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .myBtnen
    {
      width: 300%;
      padding: 10px;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      text-align: center;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .button-container {
        display: flex;
        justify-content: space-between;
        margin-top: 1.5rem;
    }
    
    .button-container button {
        width: 48%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    
    .myBtn {
        background-color: #d0f0c0; /* light green for the back button */
        color: #004d00;
    }
    
    .myBtn:hover {
        background-color: #a0d6a4; /* slightly darker light green on hover */
    }

    .myBtnen {
        background-color: #d0f0c0; /* light green for the back button */
        color: #004d00;
    }
    
    .myBtnen:hover {
        background-color: #a0d6a4; /* slightly darker light green on hover */
    }
    
    .submit-button {
        background-color: #d0f0c0; /* dark green for the submit button */
        color: #004d00;
    }
    
    .submit-button:hover {
        background-color: #a0d6a4; /* even darker green on hover */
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
   
    
    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner" >
      
      <div class="container-fluid" style="font-size: 1.6em; padding: 0; font-weight: bold;">
        <div class="d-flex align-items-center">
          <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center" >
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="./HighRise.php" style="border-bottom: 1px solid black; color:#004d00;">ကျောင်းသား/သူ</a></li>
                <li><a href="./trlogin.php" class="nav-link" style="color:#004d00;">ဆရာ/ဆရာမ</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">အုပ်ထိန်းသူ</a></li>
                <li><a href="./courses.php" class="nav-link" style="color:#004d00;">Course များ</a></li>
              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <li class="cta">
                  <form action="./php/languagechange.php" method="post">
                    <div style="display: flex;">
                      <button type="submit" name="mm" style="border-top-left-radius: 15px; border-bottom-left-radius: 15px; background: linear-gradient(135deg, #00c3ff, #ffff1c);"> <img src="./img/circle_11849045.png" alt="mm-flag" width="30px" height="30px" style="padding:2px;"/></button>
                      <button type="submit" name="en" style="border-top-right-radius: 15px; border-bottom-right-radius: 15px;"> <img src="./img/uk_4628638.png" alt="mm-flag" width="30px" height="30px" style="padding:2px;"/> </button>
                    </div>
                  </form>
                </li>
                <li class="cta">
                  <a href="adminlogin.php"><i class="fas fa-user"></i></a>
                </li>
              </ul>
            </nav>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span class="icon-menu h3"></span></a>
          </div>
        </div>
      </div>
      
    </header>

    <div>
      
      <div style="background: url('./img/homeback4.avif'); background-size: cover; background-repeat: no-repeat;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
                
                <div class="col-lg-12 mb-4">
      <div class="login-container">
        <div class="login-form">
            <h1>အကောင့်ဝင်ရန် အချက်အလက်များဖြည့်ပါ</h1>
            <form action="./php/studentlogin.php" method="post" id>
                <div class="form-grid">
                    <div class="input-group username-group">
                        <input type="text" placeholder="အသုံးပြုသူအမည်👤" name="username" required>
                    </div>
                    <div class="input-group password-group">
                        <input type="password" placeholder="လျှို့ဝှက်နံပါတ်🔑" name="password" required>
                    </div>
                    <div class="input-group">
                    <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                    </div>
                </div>
                <div class="button-container">
                <a href="./stuSignup.php"><div type="" class="myBtn">အကောင့်အသစ်ဖွင့်မည်</div></a>
                <button type="submit" class="submit-button">အကောင့်ဝင်မည်</button>
                </div>
            </form>
        </div>
    </div>
  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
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
                <li><a href="./HighRise.php" style="border-bottom: 1px solid black; color:#004d00;">Student</a></li>
                <li><a href="./trlogin.php" class="nav-link" style="color:#004d00;">Teacher</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">Guardian</a></li>
                <li><a href="./courses.php" class="nav-link" style="color:#004d00;">Courses</a></li>

              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <li class="cta">
                  <form action="./php/languagechange.php" method="post">
                  <div style="display: flex;">
                      <button type="submit" name="mm" style="border-top-left-radius: 15px; border-bottom-left-radius: 15px;"> <img src="./img/circle_11849045.png" alt="mm-flag" width="30px" height="30px" style="padding:2px;"/> </button>
                      <button type="submit" name="en" style="border-top-right-radius: 15px; border-bottom-right-radius: 15px; background: linear-gradient(135deg, #00c3ff, #ffff1c);"> <img src="./img/uk_4628638.png" alt="mm-flag" width="30px" height="30px" style="padding:2px;"/> </button>
                    </div>
                  </form>
                </li>
                <li class="cta">
                  <a href="adminlogin.php"><i class="fas fa-user"></i></a>
                </li>
              </ul>
            </nav>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span class="icon-menu h3"></span></a>
          </div>
        </div>
      </div>
      
    </header>

    <div >
      <div style="background: url('./img/homeback4.avif'); background-size: cover; background-repeat: no-repeat;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
                
                <div class="col-lg-12 mb-4">
    <div class="login-container">
        <div class="login-form">
            <h1>Please Fill Student's Information</h1>
            <form action="./php/studentlogin.php" method="post">
                <div class="form-grid">
                    <div class="input-group username-group">
                        <input type="text" placeholder="username👤" name="username" required>
                    </div>
                    <div class="input-group password-group">
                        <input type="password" placeholder="password🔑" name="password" required>
                    </div>
                    <div class="input-group">
                    <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                    </div>
                </div>
                <div class="button-container">
                <a href="./stuSignup.php"><div type="" class="myBtnen">Sign Up</div></a>
                <button type="submit" class="submit-button">Log in</button>
                </div>
            </form>
        </div>
    </div>
  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

       

      <footer class="footer-section bg-white">
        <div class="container">
        <div class="row">
            <h3>About High Rise SIS </h3>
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
  else
  {
    $_SESSION["ensession"]="english session start";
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
                <li><a href="./HighRise.php" style="border-bottom: 1px solid black; color:#004d00;">Student</a></li>
                <li><a href="./trlogin.php" class="nav-link" style="color:#004d00;">Teacher</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">Guardian</a></li>
                <li><a href="./courses.php" class="nav-link" style="color:#004d00;">Courses</a></li>

              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <li class="cta">
                  <form action="./php/languagechange.php" method="post">
                  <div style="display: flex;">
                      <button type="submit" name="mm" style="border-top-left-radius: 15px; border-bottom-left-radius: 15px;"> <img src="./img/circle_11849045.png" alt="mm-flag" width="30px" height="30px" style="padding:2px;"/> </button>
                      <button type="submit" name="en" style="border-top-right-radius: 15px; border-bottom-right-radius: 15px; background: linear-gradient(135deg, #00c3ff, #ffff1c);"> <img src="./img/uk_4628638.png" alt="mm-flag" width="30px" height="30px" style="padding:2px;"/> </button>
                    </div>
                  </form>
                </li>   
                <li class="cta">
                  <a href="adminlogin.php"><i class="fas fa-user"></i></a>
                </li>             
              </ul>
            </nav>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span class="icon-menu h3"></span></a>
          </div>
        </div>
      </div>
      
    </header>

    <div>
      
      <div style="background: url('./img/homeback4.avif'); background-size: cover; background-repeat: no-repeat;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
                
                <div class="col-lg-12 mb-4"> 
    <div class="login-container">
        <div class="login-form">
            <h1>Please Fill Student's Information</h1>
            <form action="./php/studentlogin.php" method="post">
                <div class="form-grid">
                    <div class="input-group username-group">
                        <input type="text" placeholder="username👤" name="username" required>
                    </div>
                    <div class="input-group password-group">
                        <input type="password" placeholder="password🔑" name="password" required>
                    </div>
                    <div class="input-group">
                    <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                    </div>
                </div>
                <div class="button-container">
                <a href="./stuSignup.php"><div type="" class="myBtnen">Sign Up</div></a>
                <button type="submit" class="submit-button">Log in</button>
                </div>
            </form>
        </div>
    </div>
  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      

      <footer class="footer-section bg-white">
        <div class="container">
        <div class="row">
            <h3>About High Rise SIS </h3>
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
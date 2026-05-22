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
            .sign-up-form {
    background: linear-gradient(135deg, #f2f2f2 0%, #d9e1e8 100%);
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    padding: 30px 30px 0px 20px ; /* Increased padding for more space inside the form */
    width: 500px; 
    height: 450px;/* Increased max-width for a larger form */
    margin: auto;
    position: relative;
    overflow: hidden; 
  }

.sign-up-form .form-group {
    display: flex;
    align-items: center;
    margin-bottom: 5px; /* Increased margin for more spacing between form elements */
    position: relative;
    z-index: 1;
}



.sign-up-form .form-group button {
    width: 100%;
    padding: 14px; /* Increased padding for a larger button */
    font-size: 18px; /* Increased font size for better readability */
    font-family: Myanmar3;

}
       
        .sign-up-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 120%;
            height: 120%;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: rotate(-30deg);
            z-index: 0;
        }
        .sign-up-form h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
            text-align: center;
            position: relative;
            z-index: 1;
            font-size: 1rem;
            font-weight: bold;
        }
        
        .sign-up-form .form-group label {
            flex: 1;
            margin-right: 15px;
            font-weight: bold;
            color: #444;
            font-size: 13px;
        }
        .sign-up-form .form-group input {
            flex: 2;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            font-family: Myanmar3;
            background: #fff;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .sign-up-form .form-group input:focus {
            border-color: #f06543;
            box-shadow: 0 0 8px rgba(240, 101, 67, 0.3);
            outline: none;
        }

        .sign-up-form .form-group button {
            width: 100%;
            padding: 12px ;
            border: none;
            border-radius: 8px;
            background-color: #d0f0c0;
            color: #000;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }
        .sign-up-form .form-group button:hover {
            background-color: #a0d6a4;
            transform: translateY(-2px);
        }
        .sign-up-form .form-footer {
            text-align: center;
            margin-top: 10px;
            position: relative;
            z-index: 1;
        }
        .sign-up-form .form-footer p {
            margin: 0;
            font-size: 13px;
            font-family: Myanmar3;
            color: #666;
        }
        .sign-up-form .form-footer a {
            color: yellowgreen;
            text-decoration: none;
            font-size: 1.5em;
            font-weight: bold;
        }
        .sign-up-form .form-footer a:hover {
            text-decoration: underline;
        }

        /* Popup background */
        .popup-background {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        /* Popup box */
        .popup-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .popup-box p {
            margin-bottom: 20px;
            font-size: 16px;
        }

        .popup-buttons {
            display: flex;
            justify-content: space-around;
        }

        .popup-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .popup-buttons .confirm {
            background-color: #28a745;
            color: #fff;
        }

        .popup-buttons .confirm:hover {
            background-color: #218838;
        }

        .popup-buttons .cancel {
            background-color: #dc3545;
            color: #fff;
        }

        .popup-buttons .cancel:hover {
            background-color: #c82333;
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
          <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center" style="width: 80%;">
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
                    <div class="sign-up-form">
                        <h2>အကောင့်ဖွင့်ရန် အချက်အလက်များဖြည့်ပါ</h2>
                        <form action="./php/studentSignUp.php" method="post" id="myForm">
                            <div class="form-group">
                                <label for="username">အသုံးပြုသူအမည်👤</label>
                                <input style="font-size: 11px;" type="text" id="username" name="username" placeholder="​ကျောင်းသား/သူ ၏ Edu-mail အသုံးပြုသူအမည်ကိုထည့်ပေးပါ" required>
                            </div>                            
                            <div class="form-group">
                                <label for="fullname">နာမည်အပြည့်အစုံ👤</label>
                                <input type="text" id="fullname" name="fullname" required>
                            </div>
                            <div class="form-group">
                                <label for="password">လျှို့ဝှက်နံပါတ်🔑</label>
                                <input type="password" id="password" name="password" required>
                            </div>
                            <div class="form-group">
                                <label for="password">လျှို့ဝှက်နံပါတ်🔑</label>
                                <input type="password" id="password" name="confirmpassword" required>
                            </div>
                            <div class="form-group"><p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p></div>
                            <div class="form-group">
                                <button type="submit">အကောင့်ဖွင့်မည်</button>
                            </div>
                            <div class="form-footer">
                                <p>အကောင့်ရှိပြီးသားလား? <a href="./HighRise.php">အကောင့်ဝင်ပါ</a>.</p>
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

    <!-- Popup Background -->
    <div class="popup-background" id="popupBackground">
        <!-- Popup Box -->
        <div class="popup-box">
            <p>အကောင့်အချက်အလက်များကို Admin က စိစစ်ပြီးမှသာ ဝင်လို့ရပါမည်။ <br> အကောင့်အချက်အလက်များကို စိစစ်ရန် ပေးပို့မှာလား။</p>
            <div class="popup-buttons">
                <button class="confirm" id="confirmButton">ပေးပို့မည်</button>
                <button class="cancel" id="cancelButton">မပေးပို့ပါ</button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('myForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission

            // Show the custom popup
            document.getElementById('popupBackground').style.display = 'flex';
        });

        document.getElementById('confirmButton').addEventListener('click', function() {
            // Submit the form if user confirms
            document.getElementById('myForm').submit();
        });

        document.getElementById('cancelButton').addEventListener('click', function() {
            // Hide the popup if user cancels
            document.getElementById('popupBackground').style.display = 'none';
        });
    </script>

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
                <li><a href="./HighRise.php" style="border-bottom: 1px solid black;color:#004d00;">Student</a></li>
                <li><a href="./trlogin.php" class="nav-link" style="color:#004d00;">Teacher</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">Guardian</a></li>
                <li><a href="./courses.php" class="nav-link" style="color:#004d00;">Courses</a></li>

              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
              </ul>
            </nav>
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
                    <div class="sign-up-form">
                        <h2>Please Fill Information to Create a Student Account</h2>
                        <form action="./php/studentSignUp.php" method="post" id="myForm">
                            <div class="form-group">
                                <label for="username">username👤</label>
                                <input type="text" id="username" name="username" placeholder="​​Please provide student's edumail username" required>
                            </div>
                            <div class="form-group">
                                <label for="fullname">Fullname👤</label>
                                <input type="text" id="fullname" name="fullname" required>
                            </div>
                            <div class="form-group">
                                <label for="password">password🔑</label>
                                <input type="password" id="password" name="password" required>
                            </div>
                            <div class="form-group">
                                <label for="password">confirm password🔑</label>
                                <input type="password" id="password" name="confirmpassword" required>
                            </div>
                            <div class="form-group"><p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p></div>
                            <div class="form-group">
                                <button type="submit">Sign up</button>
                            </div>
                            <div class="form-footer">
                                <p>Have you already got an account? <a href="./HighRise.php">Login</a>.</p>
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

    <!-- Popup Background -->
    <div class="popup-background" id="popupBackground">
        <!-- Popup Box -->
        <div class="popup-box">
            <p> You can log in only when Admin approved your account. <br> Do you want to send your account details to admin?</p>
            <div class="popup-buttons">
                <button class="confirm" id="confirmButton">Yes</button>
                <button class="cancel" id="cancelButton">No</button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('myForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission

            // Show the custom popup
            document.getElementById('popupBackground').style.display = 'flex';
        });

        document.getElementById('confirmButton').addEventListener('click', function() {
            // Submit the form if user confirms
            document.getElementById('myForm').submit();
        });

        document.getElementById('cancelButton').addEventListener('click', function() {
            // Hide the popup if user cancels
            document.getElementById('popupBackground').style.display = 'none';
        });
    </script>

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
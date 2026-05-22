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

     <!-- Font Awesome -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    
    <!-- Customized Bootstrap Stylesheet -->
    <link href="./mytp/coursetp/css/style.css" rel="stylesheet">  
    <style> 
      body
    {
      font-family: Myanmar3;
    }
    
    .container1{
	width: 80%;
	height: 750px;
	background: #fff;
	margin-top: 15%;
  margin-left: 20%;
  margin-bottom: 10%;
	border: 2px solid #fff;
	box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
}
.container1 .left{
	float: left;
	width: 60%;
	height: 750px;
	background: url(https://i.pinimg.com/474x/72/d5/4a/72d54ac32e485cc3e72869e99bd691d7.jpg);
	background-size: cover;
	box-sizing: border-box;

}
.container1 .right{
	float: right;
	width: 40%;
    height: 700px;
    box-sizing: border-box;
    
}
.formBox{
	width: 260%;
	padding: 5px 40px;
	box-sizing: border-box;
	height: 750px;
	background: #fff;
}
.formBox label{
	margin: 0;
	padding: 0;
	font-weight: bold;
	color: #a6af13;
}

.formBox input{
	width: 50%;
	margin-bottom: 20px;
}
.formBox input[type="text"],
.formBox input[type="password"],
.formBox input[type="email"]
{
	border: none;
	border-bottom: 2px solid #a6af13;
	outline: none;
	height: 50px;
	font-size: 15px;
	width: 50%;
}

.formBox input[type="submit"]{
	border: none;
	outline: none;
	height: 40px;
	color: #fff;
	background: #262626;
	cursor: pointer;
  margin-left: 25%;
}
.formBox input[type="submit"]:hover{
	background: #a6af13;
}
.formBox a{
	color: #262626;
	font-size: 12px;
	font-weight: bold;
}

.account
{
  text-align: center;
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
          <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;">🏅High Rise SIS</a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="./HighRise.php" style="color:#004d00;">ကျောင်းသား/သူ</a></li>
                <li><a href="./trlogin.php" style="color:#004d00;">ဆရာ/ဆရာမ</a></li>
                <li><a href="./familylogin.php" style="border-bottom: 1px solid black; color:#004d00;">အုပ်ထိန်းသူ</a></li>
                <li><a href="./courses.php" class="nav-link" style="color:#004d00;">Course များ</a></li>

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

    

    <div >
      
      <div style="background: url('./img/homeback3.jpeg'); background-size: cover; background-repeat: no-repeat;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
              <div class="container1">
                  <div class="left">
                  <div class="right">
                    <div class="formBox">
                    <h4>အုပ်ထိန်းသူ အကောင့်အသစ်ဖွင့်ရန် <br>အချက်အလက်ဖြည့်ပါ</h4>
                      <form action="./php/famsignup.php" method="post">
                        <label class="family">အုပ်ထိန်းသူ၏ အသုံးပြုသူအမည်</label>
                        <input type="text" name="fmusername"><br>
                        <label>အုပ်ထိန်းသူ၏ နာမည်အပြည့်အစုံ</label>
                        <input type="text" name="fmfullName" ><br>
                        <label>အုပ်ထိန်းသူ၏ ဖုန်းနံပါတ်</label>
                        <input type="text" name="fmphno" ><br>
                        <label>အုပ်ထိန်းသူ၏ email</label>
                        <input type="email" name="fmemail" ><br>
                        <label>ကျောင်းသား/သူ အသုံးပြုသူအမည်</label>
                        <input type="text" name="stuusername" ><br>
                        <label>အုပ်ထိန်းသူ၏ လျှို့ဝှက်နံပါတ်</label>
                        <input type="password" name="fmpassword" ><br>
                        <label>လျှို့ဝှက်နံပါတ် အတည်ပြုပါ</label>
                        <input type="password" name="fmconfirmPassword" ><br>                        
                        <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                        <input type="submit" name="submit" value="အကောင့်အသစ်ဖွင့်မည်"><br>
                        <p class="account">အကောင့်ရှိပြီးသားလား? &nbsp 
                        <a href="./familylogin.php">အကောင့်ဝင်မည်</a></p><br><br>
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
        <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;">🏅High Rise SIS</a></div>

        <div class="mx-auto text-center">
          <nav class="site-navigation position-relative text-right" role="navigation">
            <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
              <li><a href="./HighRise.php" style="color:#004d00;">Student</a></li>
              <li><a href="./trlogin.php" style="color:#004d00;">Teacher</a></li>
              <li><a href="./familylogin.php" style="border-bottom: 1px solid black; color:#004d00;">Guardian</a></li>
              <li><a href="./courses.php" class="nav-link" style="color:#004d00;">Courses</a></li>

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

  

  <div  >
    
    <div style="background: url('./img/homeback3.jpeg'); background-size: cover; background-repeat: no-repeat;">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-12">
            <div class="row align-items-center">
            
              <div class="container1">
                  <div class="left">
                  <div class="right">
                    <div class="formBox">
                    <h4>Please Fill Information to Create a Guardian Account</h4>
                      <form action="./php/famsignup.php" method="post">
                        <label class="family">Guardian username</label>
                        <input type="text" name="fmusername"><br>
                        <label>Guardian Full-name</label>
                        <input type="text" name="fmfullName" ><br>
                        <label>Guardian Phone number</label>
                        <input type="text" name="fmphno" ><br>
                        <label>Guardian email</label>
                        <input type="email" name="fmemail" ><br>
                        <label>Student username</label>
                        <input type="text" name="stuusername" ><br>
                        <label>Guardian password</label>
                        <input type="password" name="fmpassword" ><br>
                        <label>Confirm password</label>
                        <input type="password" name="fmconfirmPassword" ><br>                        
                        <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                        <input type="submit" name="submit" value="Signup"><br>
                        <p class="account">Have you already got an account? &nbsp;
                        <a href="./familylogin.php">Login</a></p><br><br>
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
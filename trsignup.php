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
    
    .login-form{
			position: relative;
			height: 120vh;
			z-index: 0;
			justify-content: center;
			display:grid;
      grid-template-rows: 1fr auto 1fr;
			align-items: center;
      margin-top: 0;
		}
		.container{
			width:1000px;
			margin:0 auto;
      padding: 3%;
		}
	
		
		.login-form h4{
			line-height: 40px;
			margin-bottom:5px;
			font-size:23px;
			font-weight: 500;
			color:#272346;
			text-align:center;
		}
		.login-form .main{
			position:relative;
			display:flex;
			margin:30px 0;

		}
		.content{
			flex-basis: 50%;
			padding:3em 2em 0 1em;
      margin-top: 10%;		    
      margin-left: 30%;
      background: linear-gradient(135deg,#f4f9fd,#2980B9);
      box-shadow: 20px 20px 30px 17px rgb(0,0,0);
			border-radius: 8px;			
		}
   
    
		.form-img{
			flex-basis: 50%;
			background: #f4f9fd;
			background-size:cover;
			padding-left:70px;
			border-top-right-radius: 8px;
			border-bottom-right-radius: 8px;
			align-items: center; 
			display: grid;
		}
		.form-img img{
			max-width: 100%;
		}
		p{
			color:#666;
			font-size: 16px;
			line-height:15px;
			opacity: 0.6;
			text-align:center;
      margin:10px;

		}
		.btn,button,input{
			border-radius: 35px;
		}
		.btn:hover,button:hover{
			color:#272346;
			transition:0.5s ease;
		}
		a{
			text-decoration: none;
		}
        .login-form form{
        	margin:30px 30px 0 20px;
           
           
        }
        .login-form input{
        	outline:none;
        	margin-bottom: 15px;
        	font-stretch: 16px;
        	color:#999;
        	text-align:left;
        	padding:14px 20px;
        	width:100%;
        	display:inline-block;
        	box-sizing: border-box;
        	background: #f7fafc;
        	transition:0.3s ease;

        }
        .login-form input:focus{
        	background: transparent;
        	border: 1px solid #4e34b6;

        }
        .login-form button{
        	font-size: 18px;
        	color:#fff;
        	width: 100%;
        	background:#4e34b6;
        	border:none;
        	padding:14px 15px;
        	font-weight: 600;
        	transition:0.3s ease;

        }

        p.account
        {          
          color: black;
          font-weight: bold;
          font-size: 1.5em;
        }

        p.account a{
        	color:#4e34b6;
         
        }
        p.account a:hover{
        	text-decoration: underline;
        }
        .prefixDiv{
          display: flex;
        
        }
        .login-form .prefix{
          display: flex;
          margin-right:0;
          height:55px;
          border-top-left-radius: 100%;
          border-bottom-left-radius: 100%;
        
        }

        .login-form .prefixName
        {
          outline:none;
        	margin-bottom: 15px;
        	font-stretch: 16px;
        	color:#999;
        	text-align:left;
        	padding:14px 20px;
        	width:100%;
          border-top-left-radius: 0;
          border-bottom-left-radius: 0;
        	display:inline-block;
        	box-sizing: border-box;
        	background: #f7fafc;
        	transition:0.3s ease;
        }
        
        @media(max-width: 736px){
        	.login-form .main{
        		flex-direction: column;
        	}
        	.login-form form{
        		margin-top:30px;
        		margin-bottom: 10px;
        	}
        	.form-img{
        		border-radius: 0;
        		border-bottom-left-radius: 8px;
        		border-bottom-right-radius: 8px;
        		order:2;

        	}
        	.content{
        		order:1;
        		border-top-left-radius: 8px;
        		border-top-right-radius: 8px;
        	}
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
          <div class="site-logo mr-auto w-25"><a href="./HighRise.php" style="font-size: 1.7em;">🏅High Rise SIS</a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="./HighRise.php" style="color:#004d00;">ကျောင်းသား/သူ</a></li>
                <li><a href="./trlogin.php" style="border-bottom: 1px solid black;color:#004d00;">ဆရာ/ဆရာမ</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">အုပ်ထိန်းသူ</a></li>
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
      
      <div style="background: url('./img/homeback3.avif'); background-size: cover; background-repeat: no-repeat;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
              <div class="login-form" >      
                  <div class="container">
                    <div class="main">
                      <div class="content">
                        <h4> ဆရာ/ဆရာမ အကောင့်အသစ်ဖွင့်ရန် အချက်အလက်များဖြည့်ပါ </h4>
                                    <form action="./php/teachersignup.php" method="post" id="myForm">
                    
                                      <input type="text" name="trusername" placeholder="အသုံးပြုသူအမည်" autofocus="" required>
                                      <div class="prefixDiv">
                                        <select class="prefix" name="prefix">
                                          <option value="Prof"> Prof </option>
                                          <option value="Dr"> Dr </option>
                                          <option value="Mr"> Mr </option>
                                          <option value="Mrs"> Mrs </option>
                                        </select>
                                        <input class="prefixName" type="text" name="fullName" placeholder="နာမည်အပြည့်အစုံ" autofocus="" required>
                                      </div>
                                      <input type="text" name="phno" placeholder="ဖုန်းနံပါတ်" autofocus="" required>
                                      <input type="email" name="email" placeholder="email" autofocus="" required>
                                      <input type="password" name="password" placeholder="လျှို့ဝှက်နံပါတ်" autofocus="" required>
                                      <input type="password" name="confirmPassword" placeholder="လျှို့ဝှက်နံပါတ် အတည်ပြုပါ" autofocus="" required>
                                      <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                                      <button class="btn" type="submit">အကောင့်အသစ်ဖွင့်မည် </button>
                                      </form><br>
                                      <p class="account">အကောင့်ရှိပြီးသားလား? <br><br><br> 
                                      <a href="./trlogin.php">အကောင့်ဝင်မည်</a></p><br><br>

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
                <li><a href="./trlogin.php" style="border-bottom: 1px solid black;color:#004d00;">Teacher</a></li>
                <li><a href="./familylogin.php" class="nav-link" style="color:#004d00;">Guardian</a></li>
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

    <div >
      
      <div style="background: url('./img/homeback3.avif'); background-size: cover; background-repeat: no-repeat;">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
              <div class="login-form" >
		
		            <div class="container">
            <div class="main">
              <div class="content">
                <h4> Please Fill Information to Create a Teacher Account </h4>
                            <form action="./php/teachersignup.php" method="post" id="myForm">
            
                              <input type="text" name="trusername" placeholder="username" autofocus="" required>
                              <div class="prefixDiv">
                                <select class="prefix" name="prefix">
                                  <option value="Prof"> Prof </option>
                                  <option value="Dr"> Dr </option>
                                  <option value="Mr"> Mr </option>
                                  <option value="Mrs"> Mrs </option>
                                </select>
                                <input class="prefixName" type="text" name="fullName" placeholder="fullname" autofocus="" required>
                              </div>
                              <input type="text" name="phno" placeholder="Phone number" autofocus="" required>
                              <input type="email" name="email" placeholder="email" autofocus="" required>
                              <input type="password" name="password" placeholder="password" autofocus="" required>
                              <input type="password" name="confirmPassword" placeholder="confirm password" autofocus="" required>                        
                              <p id="errorMessage" style="color: red;"> <?php if(isset($_GET['message'])) { echo $_GET['message']; }?> </p>
                              <button class="btn" type="submit">Sign up </button>
                              </form><br>
                              <p class="account">Have you already got an account? <br><br> 
                              <a href="./trlogin.php">Login</a></p><br><br>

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
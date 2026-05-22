<?php
  session_start();

  $trusername = $_SESSION["trusername"];
  $trun = $_GET["trusername"];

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

    <style> 
    body
    {
      font-family: Myanmar3;
    }

.main1{
	width:35%;
	height: 75vh;
  margin-top: 0;
  margin-left: 35%;
	overflow:hidden;
	background: #573b8a;
	border-radius: 10px;
  border-bottom-right-radius: 100px;
	box-shadow: 5px 20px 50px #000;

}
.signup{
	position:relative;
	width:100%;
	height: 100%;

}
label{
	color:#fff;
	font-size: 2.3em;
	justify-content:center;
	display:flex;
	font-weight: bold;
	cursor:pointer;
	transition: .5s ease-in-out;


}
input{
	width:60%;
	height: 40px;
	background: #e0dede;
	justify-content: center;
	display: flex;
	margin:20px auto;
	padding:10px;
	border:none;
	outline:none;
	border-radius: 5px;
}

select, input[type="file"]
{
  width:60%;
	height: 40px;
	background: #e0dede;
	justify-content: center;
	display: flex;
	margin:20px auto;
	padding:1px;
	border:none;
	outline:none;
	border-radius: 5px;
  overflow:hidden;

}

button{
	width:60%;
	height: 40px;
	margin:10px auto;
	justify-content: center;
	display: block;
	color:#fff;
	background-color: rgba(121, 113, 234, 0.5);
    font-size: 1em;
    font-weight: bold;
    margin-top: 20px;
    outline:none;
    border:none;
    border-radius: 5px;
    transition: .2s ease-in;
    cursor: pointer;
	
}
button:hover{
	background: #6d44b8;
}
.login{
  margin-top: 20%;
	height: 100px;
	background: linear-gradient(120deg, rgba(121, 113, 234, 0.5), rgba(256,256,256,1));
  border-radius: 100px 0 100px 0;
	transform:translateY(-200px);
	transition: .8s ease-in-out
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
                <li><a href="./trhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >ဆရာ/ဆရာမ</a></li>
                <?php
                    if($trusername!=null)
                    {
                ?>                
                <li><a href="./php/trlogout.php" style="color:#004d00;">အကောင့်ထွက်မည်</a></li>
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
    

    <div class="main1">
     	<div class="signup">
     		<form action="./php/addingcourse.php" method="post" enctype="multipart/form-data">
     		   <label for="" aria-hidden="true" style="text-align: center;">Course အချက်အလက်များ ဖြည့်ပါ</label>
     		   <input type="text" name="ccode" placeholder="Course ID" required="">
     		   <input type="text" name="cname" placeholder="Course အမည်" required="">
     		   <select name="csem" required>
              <option value="Sem-I"> Sem-I</option>
              <option value="Sem-II"> Sem-II</option>
              <option value="Sem-III"> Sem-III</option>
              <option value="Sem-IV"> Sem-IV</option>
              <option value="Sem-V"> Sem-V</option>
              <option value="Sem-VI"> Sem-VI</option>
              <option value="Sem-VII"> Sem-VII</option>
              <option value="Sem-VIII"> Sem-VIII</option>
              <option value="Sem-IX"> Sem-IX</option>
              <option value="Sem-X"> Sem-X </option>
            </select>
            <input type="file" name="cphoto" required>
            <input type="hidden" name="trusername" value="<?php echo $trun; ?>">
           <button type="submit">Course အသစ်တင်မည်</button>
     	   </form>
     	</div>
     	<div class="login">     		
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
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS</a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="./trhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >Teacher</a></li>
                <?php
                    if($trusername!=null)
                    {
                ?>                
                <li><a href="./php/trlogout.php" style="color:#004d00;">Logout</a></li>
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
    
    <div class="main1">
     	<div class="signup">
     		<form action="./php/addingcourse.php" method="post" enctype="multipart/form-data">
     		   <label for="" aria-hidden="true" style="text-align: center;">Fill in course details</label>
     		   <input tpe="text" name="ccode" placeholder="Course ID" required="">
     		   <input tpe="text" name="cname" placeholder="Course name" required="">
     		   <select name="csem" required>
              <option value="Sem-I"> Sem-I</option>
              <option value="Sem-II"> Sem-II</option>
              <option value="Sem-III"> Sem-III</option>
              <option value="Sem-IV"> Sem-IV</option>
              <option value="Sem-V"> Sem-V</option>
              <option value="Sem-VI"> Sem-VI</option>
              <option value="Sem-VII"> Sem-VII</option>
              <option value="Sem-VIII"> Sem-VIII</option>
              <option value="Sem-IX"> Sem-IX</option>
              <option value="Sem-X"> Sem-X </option>
            </select>
            <input type="file" name="cphoto" required>
            <input type="hidden" name="trusername" value="<?php echo $trun; ?>">
           <button type="submit"> Add Course</button>
     	   </form>
     	</div>
     	<div class="login">     		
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
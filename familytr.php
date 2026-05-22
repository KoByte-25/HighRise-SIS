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

    *{
			margin:0;
			padding:0;
			font-family:"myanmar3", "poppins",sans-serif;
			transition: all 0.5s linear;
			}

    section{
			display:grid;
			place-content:center;
			height: 50vh;
			background-color:transparent;
		}
		.address-card{
			width :640px;
			height: 360px;
		    position:relative;


		}
		.address-card .front,
		.address-card .back{
			height:100%;
			width: 100%;
			backface-visibility: hidden;
			border-radius:24px;
		   overflow: hidden;
		}
		 .front{
			background-color: #ffbb90;
			color:#242424;
			display: flex;
			justify-content: center;
			align-items:center;
			flex-direction: column;
			position: relative;

		}
		.address-card:hover .front{
			transform: perspective(700px) rotateX(180deg);
		}
		
		.address-card .front img{
			width:96px;
			height: 96px;
			object-fit: cover;
		}
		.address-card .front .company{
			font-size: 32px;
			font-weight: 600;
			margin-top:16px;

		}
		.address-card .front::before{
			content: "";
			border-radius: 50%;
			border:8px solid #24242420;
			position:absolute;
			top:-25%;
			height:150%;
			width:320px;
			transform: rotateZ(35deg);
		}
		.address-card .back{
			display:grid;
			grid-template-columns: 1fr 1fr;
			grid-gap:24px;
			position: absolute;
			top:0;
			left:0;
			transform:perspective(700px) rotateX(-180deg);
			background-color:#242424;

		}
		.address-card:hover .back{
			transform: perspective(700px) rotateX(0deg);
		}
		.address-card .back .image,
		.address-card .back .info{
			display:flex;
			justify-content: center;
			flex-direction: column;
			overflow: hidden;
			background-color:#242424;
			
        }
         .address-card .back .image{
        	border-top-right-radius:50%;
        	border-bottom-right-radius: 50%;
        	background-color:#ffbb90;
        	color:#242424;
        	align-items:center;

        }
        .address-card .back .image img{
        	width:112px;
        	height: 112px;
        	object-fit: cover;
        	border:2px solid #242424;
        	border-radius: 50%;
        	padding:4px;
        	margin-bottom: 16px;
        }
        .address-card .back .image h1{
        	font-size: 21px;
        	font-weight: 600;
        	margin-block:8px;
        }
        .address-card .back .image h2{
        	font-size:16px;
        	font-weight: 500;


        }
        .address-card .back .info{
        	align-items: flex-start;
        	color:#ffbb90;

        }

        .address-card .back .info .contact {
           line-height: 32px;
           margin-block:8px;
           background-color:#242424;
        }
        .address-card .back .info .contact i{
           font-size:18px;
           margin-right: 16px;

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
                <li><a href="./familyhomepage.php" style="color:#004d00;">ကျောင်းသား အချက်အလက်</a></li>
                <li><a href="./familytr.php" style="border-bottom: 1px solid black; color:#004d00;">အတန်းပိုင် ဆရာ/ဆရာမ အချက်အလက်</a></li>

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

            $sem = "";

            $selectstu = "select studentdetails.sem from familyaccount, studentdetails where familyaccount.stuusername=studentdetails.stuusername and fmusername='$fmusername'";
            $res = $conn->query($selectstu);
            if($r = $res->fetch_array())
            {
                $sem = $r[0];
            }                   

            $selectAll = "select * from classteacher, teacheraccount where classteacher.trusername=teacheraccount.trusername and classteacher.semester='$sem'";
            $result1 = $conn->query($selectAll);
            if($result1->num_rows>0)
            {
                while($r = $result1->fetch_array())
                {
    ?>       
    <section>
    <div class="address-card">
       <div class="front">
       	  <div class="company"><?php echo $r[6] . ". " . $r[5]; ?></div>
       </div>
       <div class="back">
       	 <div class="image">
       	 	<img src="./images/prof.png">
       	  <h1>  <?php echo $r[6] . ". " . $r[5]; ?></h1>
       	  <h2><?php echo $sem; ?> အတန်းပိုင်</h2>
       	</div>
      
       <div class="info">
       
       	<div class="contact">
       	 <i class="fas fa-phone"></i>
       	 <?php echo $r[8]; ?>
       	</div>
       	<div class="contact">
       	 <i class="fa fa-envelope"></i>
       	 <?php echo $r[9]; ?>
       	</div>
       </div>
   </div>
    </div >
  </section>
        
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
                <li><a href="./familyhomepage.php" style="color:#004d00;">Student Details</a></li>
                <li><a href="./familytr.php" style="border-bottom: 1px solid black; color:#004d00;">Teacher Details</a></li>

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

            $sem = "";

            $selectstu = "select studentdetails.sem from familyaccount, studentdetails where familyaccount.stuusername=studentdetails.stuusername and fmusername='$fmusername'";
            $res = $conn->query($selectstu);
            if($r = $res->fetch_array())
            {
                $sem = $r[0];
            }                   

            $selectAll = "select * from classteacher, teacheraccount where classteacher.trusername=teacheraccount.trusername and classteacher.semester='$sem'";
            $result1 = $conn->query($selectAll);
            if($result1->num_rows>0)
            {
                while($r = $result1->fetch_array())
                {
    ?>       
                <section>
    <div class="address-card">
       <div class="front">
       	  <div class="company"><?php echo $r[6] . ". " . $r[5]; ?></div>
       </div>
       <div class="back">
       	 <div class="image">
       	 	<img src="./images/prof.png">
       	  <h1>  <?php echo $r[6] . ". " . $r[5]; ?></h1>
       	  <h2><?php echo $sem; ?>'s Class Teacher</h2>
       	</div>
      
       <div class="info">
       
       	<div class="contact">
       	 <i class="fas fa-phone"></i>
       	 <?php echo $r[8]; ?>
       	</div>
       	<div class="contact">
       	 <i class="fa fa-envelope"></i>
       	 <?php echo $r[9]; ?>
       	</div>
       </div>
   </div>
    </div >
  </section>
        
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
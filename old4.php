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
      table tr td
      {                
        width: 500px;
        height: 30px;
      }

      .myText
      {
        font-size: 1.1em;
        padding: 0 3%;
      }

      .mytd
      {
        
        width: 100px;
      }

      .myTd1
      {
        width: 100px;
      }
    </style>
    
  </head>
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
                <li><a href="./adminhome.php" style="color:#004d00;">Student</a></li>
                <li><a href="./admintr.php" class="nav-link" style="border-bottom: 1px solid black; color:#004d00;">Teacher</a></li>
                
                <li><a href="./highrise.php" class="nav-link" style="color:#004d00;">Logout</a></li>
              </ul>
            </nav>
          </div>        
          
        </div>
      </div>
      
    </header>

    <div class="intro-section" id="home-section" style="background-color: rgba(121, 113, 234, 0.5);">        
    </div>      
    
    <div class="" style="width: 400px; height: 50px; display: flex;border-bottom: 1px solid black; margin: 1%; margin-left: 35%; gap: 10px;">
      <a href="./admintr.php" style="color: black; text-decoration: none; padding: 10px;"> Requested Teacher Account 
      <?php
        $approval = "waiting";

        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select * from teacheraccount where approval='$approval'";

        $result = $conn->query($selectQuery);
        if($result->num_rows==0)
        {
          echo "";
        }
        else
        {
          echo "<sup>".$result->num_rows."</sup>";
        }
      ?>
      </a>
      <a href="./admintracc.php" style="color: blue; padding: 10px; text-decoration: none;"> Teacher Account </a>
    </div>
      
    <?php
        $traccselect = "select * from teacheraccount where approval='approved'";
        $traccres = $conn->query($traccselect);

        if($traccres->num_rows>0)
        {
            while($r = $traccres->fetch_array())
            {
    ?>
    <div style="width: 500px; background: rgba(121, 113, 234, 0.5); color: black; border: 1px solid lightcyan; margin-left: 30%; margin-top: 1%;" >
      <table>
        <tr>
          <td class="mytd myText"> username: </td>
          <td class="myText"> <?php echo $r[0]; ?></td>
          <td rowspan="2" class="myTd1" style="text-align: right; font-size: 1em;"> 
            <?php
                $selectctr = "select * from classteacher where trusername='" . $r[0] ."'";
                $ctrres = $conn->query($selectctr);
                if($ctrres->num_rows>0)
                {
                }
                else
                {
            ?>
              <form action="./php/addclasstr.php" method="post">
                <select name="sem">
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
                <input type="hidden" name="trusername" value="<?php echo $r[0]; ?>">
                <input type="submit" value="Make class teacher" style="background-color: cyan;" >
              </form>
            <?php
                }
            ?>        
          </td>
        </tr>
        <tr>
          <td class="mytd myText">  fullname: </td>
          <td class="myText">  <?php echo $r[3] .". " . $r[2]; ?></td>
        </tr>
        <?Php
            if($ctrres->num_rows>0)
            { 
                while($r = $ctrres->fetch_array())
                {           
        ?>
        <tr>
            <td colspan="2" style="text-align: center;"> <?php echo $r[1] . "'s class teacher."; ?> </td>
        </tr>
        <?php
                }
            }
        ?>
      </table>
    </div>
    <?php
            }
        }
    ?>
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
</html>
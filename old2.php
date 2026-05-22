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
      table {

width: 70%;
border-collapse: collapse;
background-color: wheat;
margin-left: 15%;
margin-top: 20px;
}

table th
{
text-align: center;
}

table, th, td {
border: 1px solid black;
}
th, td {
padding: 8px;
text-align: left;
}
input[type="text"] {
width: 100%;
box-sizing: border-box;
}
.multi-line {
display: flex;
flex-direction: column;

}
.multi-line div {
border-bottom: 1px solid black; /* Border between lines */
padding: 4px; /* Padding inside each line */
}
.multi-line2 {
display: relative;
flex-direction: column;

}
.multi-line2 div {
border-bottom: 1px solid black; /* Border between lines */
padding: 8px; /* Padding inside each line */
}

.mycontainer {
max-width: 600px;
margin: 0 auto;
background: greenyellow;
padding: 20px;
border-radius: 8px;
box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
label {
display: block;
margin-bottom: 8px;
font-weight: bold;
color: #333;
}
input[type="date"],
input[type="checkbox"] {
margin-bottom: 10px;
}
input[type="date"] {
width: 100%;
padding: 10px;
border: 1px solid #ccc;
border-radius: 4px;
box-sizing: border-box;
}
.checkbox-group {
margin-bottom: 20px;
}
.checkbox-group input[type="checkbox"] {
margin-right: 8px;
}
.checkbox-group label {
display: inline;
font-weight: normal;
color: #555;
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
                <li><a href="./adminhome.php" style="border-bottom: 1px solid black; color:#004d00;">Student</a></li>
                <li><a href="./admintr.php" class="nav-link" style="color:#004d00;">Teacher</a></li>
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
      <a href="./adminhome.php" style="color: black; text-decoration: none; padding: 10px;"> Requested Student Account 
      <?php
        $approval = "waiting";

        $conn = new mysqli("localhost", "root", "root", "highrise");

        $selectQuery = "select * from studentaccount where approval='$approval'";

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
      <a href="./adminstuacc.php" style="color: blue; padding: 10px; text-decoration: none;"> Student Account </a>
    </div>
      
    <?php
        $stuusername = isset($_GET["stuusername"])?$_GET["stuusername"]:"";
        $studetselect = "SELECT * from studentdetails,studentfather,studentmother WHERE studentdetails.stuusername=studentfather.stuusername and studentdetails.stuusername=studentmother.stuusername and studentdetails.stuusername='$stuusername'";

        $studetres = $conn->query($studetselect);

        if($studetres->num_rows>0)
        {
            while($r = $studetres->fetch_array())
            {
    ?>
    
    <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> Student Detail </th>
                </tr>
                <tr>
                    <th> Applier </th>
                    <th> Student </th>
                    <th> Father </th>
                    <th> Mother </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="multi-line">
                        <div> Name(Myanmar) </div>
                        <div> Name(English) </div>
                    </td>
                <td class="multi-line2">
                    <div><?php echo $r[1]; ?></div>
                    <div><?php echo $r[2]; ?></div>
                </td>
                    <td class="multi-line2">
                    <div><?php echo $r[16]; ?></div>
                    <div><?php echo $r[17]; ?></div>
                </td>
                    <td class="multi-line2">
                    <div><?php echo $r[26]; ?></div>
                    <div><?php echo $r[27]; ?></div>
                </td>
                </tr>
                <tr>
                    <td> Nationality </td>
                    <td><?php echo $r[3]; ?></td>
                    <td><?php echo $r[19]; ?></td>
                    <td><?php echo $r[29]; ?></td>
                </tr>
                <tr>
                    <td> Religion </td>
                    <td><?php echo $r[4]; ?></td>
                    <td><?php echo $r[20]; ?></td>
                    <td><?php echo $r[30]; ?></td>
                </tr>
                <tr>
                    <td> Birth-Place </td>
                    <td><?php echo $r[5]; ?></td>
                    <td><?php echo $r[21]; ?></td>
                    <td><?php echo $r[31]; ?></td>
                </tr>
                <tr>
                    <td> Region/State </td>
                    <td><?php echo $r[6]; ?></td>
                    <td><?php echo $r[22]; ?></td>
                    <td><?php echo $r[32]; ?></td>
                </tr>
                <tr>
                    <td> National Registration Number </td>
                    <td><?php echo $r[7]; ?></td>
                    <td><?php echo $r[23]; ?></td>
                    <td><?php echo $r[33]; ?></td>
                </tr>
                <tr>
                    <td> Birth-Date </td>
                    <td><?php echo $r[8]; ?></td>
                    <td colspan="2"><label for="comments">Email:Address & Phone number</label><br>
                    <?php echo $r[9]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td> Blood Type </td>
                    <td>
                    <?php echo $r[10]; ?>
                    </td>
                <td colspan="2"><label for="comments">Matriculation Exam's Details</label><br>
                <?php echo $r[11]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">Father's Occupation/Position/Full Address</label><br>
                    <?php echo $r[24]; ?><br>
                    </td>
                    <td colspan="2"><label for="comments">Full Address</label><br>
                    <?php echo $r[12]; ?></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">Semester</label><br>
                    <?php echo $r[14]; ?><br>
                    </td>                    
                </tr>

            </tbody>
        </table>
    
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
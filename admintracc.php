<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>High Rise SIS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="./mytp/admintp/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="./mytp/admintp/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="./mytp/admintp/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="./mytp/admintp/css/style.css" rel="stylesheet">

    <style> 
        body
    {
      font-family: Myanmar3;
    }
    
      table tr td
      {                
        width: 500px;
        height: 30px;
        color: whitesmoke;
        padding: 2%;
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

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3" style="width: 310px;">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="#" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-user-edit me-2"></i> High Rise SIS's <br> Administartor Page</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <!-- <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Jhon Doe</h6>
                        <span>Admin</span>
                    </div> -->
                </div>
                <div class="navbar-nav w-300" style="width: 100%;">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-user me-2"></i>Students Information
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
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="adminhome.php" class="dropdown-item" style="color: #0dcaf0">Requested Student Accounts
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
                            <a href="./adminstuacc.php" class="dropdown-item" style="color: #0dcaf0">Student Accounts</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Instructors Information
                        <?php
                            $trapproval = "waiting";

                            $conn = new mysqli("localhost", "root", "root", "highrise");

                            $trselectQuery = "select * from teacheraccount where approval='$trapproval'";

                            $trresult = $conn->query($trselectQuery);
                            if($trresult->num_rows==0)
                            {
                            echo "";
                            }
                            else
                            {
                            echo "<sup>".$trresult->num_rows."</sup>";
                            }
                        ?>
                        </a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="./admintr.php" class="dropdown-item" style="color: #0dcaf0">Requested Instructor Accounts
                            <?php
                                $trapproval = "waiting";

                                $conn = new mysqli("localhost", "root", "root", "highrise");
    
                                $trselectQuery = "select * from teacheraccount where approval='$trapproval'";
    
                                $trresult = $conn->query($trselectQuery);
                                if($trresult->num_rows==0)
                                {
                                echo "";
                                }
                                else
                                {
                                echo "<sup>".$trresult->num_rows."</sup>";
                                }
                            ?>
                            </a>
                            <a href="./admintracc.php" class="dropdown-item active" style="color: #0dcaf0">Instructor Accounts</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0" style="margin-left: 4%;">
                <h1 style="color: #0dcaf0">Instructor Accounts</h1>    
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a href="./highrise.php" class="btn btn-outline-info">
                            Logout
                        </a>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->


            <!-- Button Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6" style="width: 95%;">
                    <?php
                        $traccselect = "select * from teacheraccount where approval='approved'";
                        $traccres = $conn->query($traccselect);

                        if($traccres->num_rows>0)
                        {
                            while($r = $traccres->fetch_array())
                            {
                    ?>
                        <div class="bg-secondary rounded mb-4" style="width: 80%; height:auto; margin-left: 10%;">
                        <table>
                            <tr>
                              <td class="mytd myText"> Username: </td>
                              <td class="myText"> <?php echo $r[0]; ?></td>
                              <td rowspan="2" class="myTd1" style="text-align: right; font-size: 1em;"> 
                                <?php
                                    $selectctr = "select * from classteacher where trusername='" . $r[0] ."'";
                                    $ctrres = $conn->query($selectctr);
                                    if($ctrres->num_rows>0)
                                    {
                                ?>
                                    <form action="./php/changeclasstr.php" method="post">
                                        <select name="sem" style="margin: 5% 0; width: 168px; height: 40px; border-top-right-radius: 50%;">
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
                                            <option value="None"> None </option>

                                        </select>          
                                        <input type="hidden" name="trusername" value="<?php echo $r[0]; ?>">
                                        <input type="submit" value="Change Semeter" class="btn btn-info" style="width: 168px;">
                                      </form>
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                  <form action="./php/addclasstr.php" method="post">
                                    <select name="sem" style="margin: 5% 0; width: 168px; height: 40px; border-top-right-radius: 50%;">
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
                                    <input type="submit" value="Make class teacher" class="btn btn-info">
                                  </form>
                                <?php
                                    }
                                ?>        
                              </td>
                            </tr>
                            <tr>
                              <td class="mytd myText">  Fullname: </td>
                              <td class="myText">  <?php echo $r[3] .". " . $r[2]; ?></td>
                            </tr>
                            <?Php
                                if($ctrres->num_rows>0)
                                { 
                                    while($r = $ctrres->fetch_array())
                                    {           
                            ?>
                            <tr>
                                <td colspan="2" style="text-align: center; color: #ffc107"> <?php echo $r[1] . "'s class teacher."; ?> </td>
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
                    </div>
                    
                </div>
            </div>
            <!-- Button End -->


            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4" style="margin-top: 400px; width: 100%; margin-left: 2%;">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                        Copyright &copy;<script>document.write(new Date().getFullYear());</script> High Rise SIS, All rights reserved.
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./mytp/admintp/lib/chart/chart.min.js"></script>
    <script src="./mytp/admintp/lib/easing/easing.min.js"></script>
    <script src="./mytp/admintp/lib/waypoints/waypoints.min.js"></script>
    <script src="./mytp/admintp/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="./mytp/admintp/lib/tempusdominus/js/moment.min.js"></script>
    <script src="./mytp/admintp/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="./mytp/admintp/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="./mytp/admintp/js/main.js"></script>
</body>

</html>
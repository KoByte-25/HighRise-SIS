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
        
      table {

width: 100%;
height: 100%;
border-collapse: collapse;
background-color: wheat;
margin-left: 8%;
margin-top: 20px;
}

table th
{
text-align: center;
}

table, th, td {
border: 2px solid black;
color: black;
font-weight: bold;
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
border-bottom: 2px solid black; /* Border between lines */
padding: 4px; /* Padding inside each line */
}
.multi-line2 {
display: relative;
flex-direction: column;

}
.multi-line2 div {
border-bottom: 2px solid black; /* Border between lines */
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
                <!-- <div class="d-flex align-items-center ms-4 mb-4">
                    <!-- <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Jhon Doe</h6>
                        <span>Admin</span>
                    </div> 
                </div> -->
                <div class="navbar-nav w-300" style="width: 100%;">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown"><i class="fa fa-user me-2"></i>Students Information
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
                            <a href="./adminstuacc.php" class="dropdown-item active" style="color: #0dcaf0">Student Accounts</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Instructors Information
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
                            <a href="./admintracc.php" class="dropdown-item" style="color: #0dcaf0">Instructor Accounts</a>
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
                <h1 style="color: #0dcaf0"> Student Accounts</h1>    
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
                    <div class="col-sm-12 col-xl-6" style="width: 90%;">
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
                                    <th colspan="4" style="text-align: center; font-size: 2em;"> Student Detail </th>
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
                    </div>
                    
                </div>
            </div>
            <!-- Button End -->


            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4" style="margin-top: 100px; width: 100%; margin-left: 2%;">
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
<?php
  session_start();

  $stuusername = $_SESSION["stuusername"];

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

     <!-- Font Awesome -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    
    <!-- Customized Bootstrap Stylesheet -->
    <link href="./mytp/coursetp/css/style.css" rel="stylesheet">
    <style>
        body
    {
      font-family: Myanmar3;
    }
    
        table {

            width: 70%;
            border-collapse: collapse;
            margin-left: 15%;
            margin-top: 20px;
            background-color: white;
            border-radius:10px;
            box-shadow: 5px 5px 10px #000;
        }

        table th
        {
            text-align: center;
            color:whit;
            background-color: rgb(145,253,148);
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
            border:none;
            font-weight: bold;

        }
         .multi-line div {
            border-bottom: 1px solid black; /* Border between lines */
            padding: 8px; /* Padding inside each line */
        }
        .multi-line2 {
            display: relative;
            flex-direction: column;
            font-weight: bold;

        }
         .multi-line2 div {
            border-bottom: 1px solid black; /* Border between lines */
            padding: 8px; 
            font-weight: bold;/* Padding inside each line */
        }

        .mycontainer {
            width: 800px;
            margin: 0 auto;
            background:#f4f4f4 ;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 5px 5px 10px #000;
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
        
        #btn{
            margin-left:320px;
            background-color: rgb(146,208,80);
            border-radius:10px;
            color:white;
            font-weight: bold;
            box-shadow:5px 5px 5px #000;
        }
        
        tr{
            font-weight:bold;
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
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">                
                <li><a href="./stuhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >ကျောင်းသား/သူ</a></li>
                <?php
                    if($stuusername!=null)
                    {
                ?>                
                <li><a href="./php/stulogout.php" style="color:#004d00;">အကောင့်ထွက်မည်</a></li>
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

        $selectQuery = "select * from studentdetails where stuusername='$stuusername'";
        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
    ?>
    <form action="./php/updatestudentdetails.php" method="post">
        <div class="mycontainer">
            <input type="hidden" name="stuusername" value="<?php echo $stuusername?>">
            <b> ကွန်ပျူတာ တက္ကသိုလ် (ပုသိမ်) </b>တွင်
            <select name="eduyear">
                <option value="2024-2025">၂၀၂၄-၂၀၂၅</option>
                <option value="2025-2026">၂၀၂၅-၂၀၂၆</option>
                <option value="2026-2027">၂၀၂၆-၂၀၂၇</option>
            </select>
            <b>ပညာသင်နှစ်အတွက်</b>
            <select name="sem">
                <option value="Sem-I"> ပထမနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-II"> ပထမနှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-III"> ဒုတိယနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-IV"> ဒုတိယနှစ်နှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-V"> တတိယနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-VI"> တတိယနှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-VII"> စတုတ္ထနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-VIII"> စတုတ္ထနှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-IX"> ပဥ္စမနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-X"> ပဥ္စမနှစ် ဒုတိယနှစ်ဝက်</option>

            </select>
            <b>သင်တန်းသို့ တက်ရောက်ခွင့်ပြုပါရန်လျှောက်ထားအပ်ပါသည်</b><br>
            <p style="color: red;"> <?php echo isset($_GET["errorMessage"])?$_GET["errorMessage"]:""; ?></p>
            <input id="btn" type="submit" value="လျှောက်မည်">
        </div>
    </form>
    <?php
            $selectAll = "SELECT * from studentdetails,studentfather,studentmother WHERE studentdetails.stuusername=studentfather.stuusername and studentdetails.stuusername=studentmother.stuusername and studentdetails.stuusername='$stuusername'";
            $result1 = $conn->query($selectAll);
            if($result1->num_rows>0)
            {
                while($r = $result1->fetch_array())
                {
    ?>       
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> ကျောင်းသား အချက်အလက် အပြည့်အစုံ </th>
                </tr>
                <tr>
                    <th> ပညာသင်ခွင့်တောင်းသူ </th>
                    <th> ကျောင်းသား/ကျောင်းသူ </th>
                    <th> အဘ </th>
                    <th> အမိ </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="multi-line">
                        <div> အမည်(မြန်မာ) </div>
                        <div> အမည်(English) </div>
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
                    <td> လူမျိုး </td>
                    <td><?php echo $r[3]; ?></td>
                    <td><?php echo $r[19]; ?></td>
                    <td><?php echo $r[29]; ?></td>
                </tr>
                <tr>
                    <td> ကိုးကွယ်သည့်ဘာသာ </td>
                    <td><?php echo $r[4]; ?></td>
                    <td><?php echo $r[20]; ?></td>
                    <td><?php echo $r[30]; ?></td>
                </tr>
                <tr>
                    <td> မွေးဖွားရာဇာတိ </td>
                    <td><?php echo $r[5]; ?></td>
                    <td><?php echo $r[21]; ?></td>
                    <td><?php echo $r[31]; ?></td>
                </tr>
                <tr>
                    <td> မြို့နယ်/ပြည်နယ်/တိုင်း </td>
                    <td><?php echo $r[6]; ?></td>
                    <td><?php echo $r[22]; ?></td>
                    <td><?php echo $r[32]; ?></td>
                </tr>
                <tr>
                    <td> မှတ်ပုံတင်အမှတ် </td>
                    <td><?php echo $r[7]; ?></td>
                    <td><?php echo $r[23]; ?></td>
                    <td><?php echo $r[33]; ?></td>
                </tr>
                <tr>
                    <td> မွေးသက္ကရာဇ် </td>
                    <td><?php echo $r[8]; ?></td>
                    <td colspan="2"><label for="comments">Email:Addressနှင့် ကျောင်းသား/သူကိုင်ဆောင်သည့်ဖုန်းနံပါတ်</label><br>
                    <?php echo $r[9]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td> သွေးအုပ်စု </td>
                    <td>
                    <?php echo $r[10]; ?>
                    </td>
                <td colspan="2"><label for="comments">တက္ကသိုလိ ဝင်တန်း စာမေးပွဲအောင်မြင်သည့်</label><br>
                <?php echo $r[11]; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">အဖ အုပ်ထိန်းသူ၏ အလုပ်အကိုင်/ရာထူးဌာန/လိပ်စာအပြည့်အစုံ</label><br>
                    <?php echo $r[24]; ?><br>
                    </td>
                    <td colspan="2"><label for="comments">အမြဲတမ်းနေထိုင်သည့် လိပ်စာအပြည့်အစုံ</label><br>
                    <?php echo $r[12]; ?></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td><label for="comments">ပညာသင်နှစ်</label><br>
                    <?php echo $r[13]; ?><br>
                    </td>
                    <td><label for="comments">တက်ရောက်နေသည့်အတန်း</label><br>
                    <?php echo $r[14]; ?><br>
                    </td>
                    <td colspan="2"> သင့်အုပ်ထိန်းသူ အသုံးပြုသူ အမည်သည် <b> <?php echo $r[18]; ?> </b>သို့မဟုတ် <b> <?php echo $r[28]; ?> ဖြစ်ရပါမည်။ </b>
                    </td>
                </tr>

            </tbody>
        </table> 
    <?php
                }
            }
        }
        else
        {
    ?>
    <form action="./php/addStudentDetails.php" method="post">
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> ပညာသင်ခွင့်လျှောက်လွှာ </th>
                </tr>
                <tr>
                    <th colspan="4" style="text-align: right;"> <input readonly name="stuusername" value="<?php echo $stuusername; ?>"> </th>
                </tr>
                <tr>
                    <th> ပညာသင်ခွင့်တောင်းသူ </th>
                    <th> ကျောင်းသား/ကျောင်းသူ </th>
                    <th> အဘ </th>
                    <th> အမိ </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="multi-line">
                        <div> အမည်(မြန်မာ) </div>
                        <div> အမည်(English) </div>
                    </td>
                <td class="multi-line2">
                    <div><input type="text" name="stunamemm" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></div>
                    <div><input type="text" name="stunameen" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></div>
                </td>
                    <td class="multi-line2">
                    <div><input type="text" name="stufnamemm" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></div>
                    <div><input type="text" name="stufnameen" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></div>
                </td>
                    <td class="multi-line2">
                    <div><input type="text" name="stumnamemm" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></div>
                    <div><input type="text" name="stumnameen" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></div>
                </td>
                </tr>
                <tr>
                    <td> လူမျိုး </td>
                    <td><input type="text" name="stunationality" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stufnationality" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stumnationality" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                </tr>
                <tr>
                    <td> ကိုးကွယ်သည့်ဘာသာ </td>
                    <td><input type="text" name="stureligion" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stufreligion" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stumreligion" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                </tr>
                <tr>
                    <td> မွေးဖွားရာဇာတိ </td>
                    <td><input type="text" name="stutown" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                <td><input type="text" name="stuftown" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stumtown" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                </tr>
                <tr>
                    <td> မြို့နယ်/ပြည်နယ်/တိုင်း </td>
                    <td><input type="text" name="sturegion" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stufregion" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stumregion" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                </tr>
                <tr>
                    <td> မှတ်ပုံတင်အမှတ် </td>
                <td><input type="text" name="stunrc" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                <td><input type="text" name="stufnrc" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td><input type="text" name="stumnrc" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                </tr>
                <tr>
                    <td> မွေးသက္ကရာဇ် </td>
                    <td><input type="date" name="birthday" placeholder="ဤနေရာတွင် ဖြည့်စွက်ပါ"></td>
                    <td colspan="2"><label for="comments">Email:Addressနှင့် ကျောင်းသား/သူကိုင်ဆောင်သည့်ဖုန်းနံပါတ်</label><br>
            <textarea name="emailandphno" id="comments" name="comments" placeholder="ကျောင်းသား/ဖုန်းနံပါတ်နှင့် email ထည့်ရန်" rows="3" cols="50"></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td> သွေးအုပ်စု </td>
                    <td>
                        <input type="radio" name="Blood" value="A" requied>A<br>
                        <input type="radio" name="Blood" value="B" required>B<br>
                        <input type="radio" name="Blood" value="O" required>O<br>
                        <input type="radio" name="Blood" value="AB" required>AB
                    </td>
                <td colspan="2"><label for="comments">တက္ကသိုလိ ဝင်တန်း စာမေးပွဲအောင်မြင်သည့်</label><br>
            <textarea name="exam" id="comments" name="comments" placeholder="ခုံအမှတ်:  ခုနှစ်:   စာစစ်ဌာန:" rows="3" cols="50"></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">အဖ အုပ်ထိန်းသူ၏ အလုပ်အကိုင်/ရာထူးဌာန/လိပ်စာအပြည့်အစုံ</label><br>
            <textarea name="stufjobs" id="comments" name="comments" placeholder="ဤနေရာတွင် ဖြည့်ရန်" rows="3" cols="50"></textarea><br>
                    </td>
                    <td colspan="2"><label for="comments">အမြဲတမ်းနေထိုင်သည့် လိပ်စာအပြည့်အစုံ</label><br>
            <textarea name="stuplace" id="comments" name="comments" placeholder="ဤနေရာတွင် ဖြည့်ရန်" rows="3" cols="50"></textarea><br>
                    </td>
                </tr>

            </tbody>
        </table> 
        <div class="mycontainer">
                <b> ကွန်ပျူတာ တက္ကသိုလ် (ပုသိမ်) </b>တွင်
                <select name="eduyear">
                    <option value="2024-2025">2024-2025</option>
                    <option value="2025-2026">2024-2025</option>
                    <option value="2026-2027">2024-2025</option>
                </select>
                <b>ပညာသင်နှစ်အတွက်</b>
                <select name="sem">
                <option value="Sem-I"> ပထမနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-II"> ပထမနှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-III"> ဒုတိယနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-IV"> ဒုတိယနှစ်နှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-V"> တတိယနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-VI"> တတိယနှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-VII"> စတုတ္ထနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-VIII"> စတုတ္ထနှစ် ဒုတိယနှစ်ဝက်</option>
                <option value="Sem-IX"> ပဥ္စမနှစ် ပထမနှစ်ဝက်</option>
                <option value="Sem-X"> ပဥ္စမနှစ် ဒုတိယနှစ်ဝက်</option>

                </select>
                <b>သင်တန်းသို့ တက်ရောက်ခွင့်ပြုပါရန်လျှောက်ထားအပ်ပါသည်</b><br>
                <input type="submit" value="လျှောက်မည်">
        </div>        
    </form>           
    <?php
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
  elseif($en != "")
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
          <div class="site-logo mr-auto w-25"><a href="#" style="font-size: 1.7em;">🏅High Rise SIS </a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">                
                <li><a href="./stuhomepage.php" style="border-bottom: 1px solid black; color:#004d00;" >Student</a></li>
                <?php
                    if($stuusername!=null)
                    {
                ?>                
                <li><a href="./php/stulogout.php" style="color:#004d00;">Logout</a></li>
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

        $selectQuery = "select * from studentdetails where stuusername='$stuusername'";
        $result = $conn->query($selectQuery);
        if($result->num_rows > 0)
        {
    ?>
    <form action="./php/updatestudentdetails.php" method="post">
        <div class="mycontainer">
            <input type="hidden" name="stuusername" value="<?php echo $stuusername?>">
            I respectfully request consideration for admission to the <b> University of Computer Studies, (Pathein), for academic year</b>
            <select name="eduyear">
                <option value="2024-2025">2024-2025</option>
                <option value="2025-2026">2025-2026</option>
                <option value="2026-2027">2026-2027</option>
            </select>
            <b> for </b>            
            <select name="sem">
            <option value="Sem-I"> First Year First Semester </option>
                    <option value="Sem-II"> First Year Second Semester </option>
                    <option value="Sem-III"> Second Year First Semester </option>
                    <option value="Sem-IV"> Second Year Second Semester </option>
                    <option value="Sem-V"> Third Year First Semester </option>
                    <option value="Sem-VI"> Third Year Second Semester </option>
                    <option value="Sem-VII"> Fourth Year First Semester </option>
                    <option value="Sem-VIII"> Fourth Year Second Semester </option>
                    <option value="Sem-IX"> Fifth Year First Semester </option>
                    <option value="Sem-X"> Fifth Year Second Semester </option>
            </select><br><br>
            <p style="color: red;"> <?php echo isset($_GET["errorMessage"])?$_GET["errorMessage"]:""; ?></p>
            <input id="btn" type="submit" value="Submit">
        </div>
    </form>
    <?php
            $selectAll = "SELECT * from studentdetails,studentfather,studentmother WHERE studentdetails.stuusername=studentfather.stuusername and studentdetails.stuusername=studentmother.stuusername and studentdetails.stuusername='$stuusername'";
            $result1 = $conn->query($selectAll);
            if($result1->num_rows>0)
            {
                while($r = $result1->fetch_array())
                {
    ?>       
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> Student Details </th>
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
                    <td colspan="2"><label for="comments">Email:Address & Phone number </label><br>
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
                    <td colspan="2"><label for="comments">Father's Occupation/Position/Full Address </label><br>
                    <?php echo $r[24]; ?><br>
                    </td>
                    <td colspan="2"><label for="comments">Full Address</label><br>
                    <?php echo $r[12]; ?></textarea><br>
                    </td>
                </tr>
                <tr>
                <td><label for="comments">Academic Year</label><br>
                    <?php echo $r[13]; ?><br>
                    </td>
                    <td colspan="2"><label for="comments">Semester</label><br>
                    <?php echo $r[14]; ?><br>
                    </td>
                    <td colspan="2"> Your guardian username must be <b> <?php echo $r[18]; ?> </b> or <b> <?php echo $r[28]; ?> </b>
                    </td>
                </tr>

            </tbody>
        </table> 
    <?php
                }
            }
        }
        else
        {
    ?>
    <form action="./php/addStudentDetails.php" method="post">
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="text-align: center;"> Application Form </th>
                </tr>
                <tr>
                    <th colspan="4" style="text-align: right;"> <input readonly name="stuusername" value="<?php echo $stuusername; ?>"> </th>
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
                    <div><input type="text" name="stunamemm" placeholder="Please Enter Here"></div>
                    <div><input type="text" name="stunameen" placeholder="Please Enter Here"></div>
                </td>
                    <td class="multi-line2">
                    <div><input type="text" name="stufnamemm" placeholder="Please Enter Here"></div>
                    <div><input type="text" name="stufnameen" placeholder="Please Enter Here"></div>
                </td>
                    <td class="multi-line2">
                    <div><input type="text" name="stumnamemm" placeholder="Please Enter Here"></div>
                    <div><input type="text" name="stumnameen" placeholder="Please Enter Here"></div>
                </td>
                </tr>
                <tr>
                    <td> Nationality </td>
                    <td><input type="text" name="stunationality" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stufnationality" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stumnationality" placeholder="Please Enter Here"></td>
                </tr>
                <tr>
                    <td> Religion </td>
                    <td><input type="text" name="stureligion" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stufreligion" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stumreligion" placeholder="Please Enter Here"></td>
                </tr>
                <tr>
                    <td> Birth-Place </td>
                    <td><input type="text" name="stutown" placeholder="Please Enter Here"></td>
                <td><input type="text" name="stuftown" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stumtown" placeholder="Please Enter Here"></td>
                </tr>
                <tr>
                    <td> Region/State </td>
                    <td><input type="text" name="sturegion" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stufregion" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stumregion" placeholder="Please Enter Here"></td>
                </tr>
                <tr>
                    <td> National Registration Number </td>
                <td><input type="text" name="stunrc" placeholder="Please Enter Here"></td>
                <td><input type="text" name="stufnrc" placeholder="Please Enter Here"></td>
                    <td><input type="text" name="stumnrc" placeholder="Please Enter Here"></td>
                </tr>
                <tr>
                    <td> Birth-Date </td>
                    <td><input type="date" name="birthday" placeholder="Please Enter Here"></td>
                    <td colspan="2"><label for="comments">Email:Address & Phone number</label><br>
            <textarea name="emailandphno" id="comments" name="comments" placeholder="Student's Phone number & email" rows="3" cols="50"></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td> Blood Type </td>
                    <td>
                        <input type="radio" name="Blood" value="A" requied>A<br>
                        <input type="radio" name="Blood" value="B" required>B<br>
                        <input type="radio" name="Blood" value="O" required>O<br>
                        <input type="radio" name="Blood" value="AB" required>AB
                    </td>
                <td colspan="2"><label for="comments">Matriculation Exam's Details</label><br>
            <textarea name="exam" id="comments" name="comments" placeholder="Roll-no:  Year:   Examination Department:" rows="3" cols="50"></textarea><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><label for="comments">Father's Occupation/Position/Full Address</label><br>
            <textarea name="stufjobs" id="comments" name="comments" placeholder="Provide details here" rows="3" cols="50"></textarea><br>
                    </td>
                    <td colspan="2"><label for="comments">Full Address</label><br>
            <textarea name="stuplace" id="comments" name="comments" placeholder="Provide details here" rows="3" cols="50"></textarea><br>
                    </td>
                </tr>

            </tbody>
        </table> 
        <div class="mycontainer">
        I respectfully request consideration for admission to the <b> University of Computer Studies, (Pathein), for academic year</b>
                <select name="eduyear">
                    <option value="2024-2025">2024-2025</option>
                    <option value="2025-2026">2025-2026</option>
                    <option value="2026-2027">2026-2027</option>
                </select>
                <b>for</b>
                <select name="sem">
                    <option value="Sem-I"> First Year First Semester </option>
                    <option value="Sem-II"> First Year Second Semester </option>
                    <option value="Sem-III"> Second Year First Semester </option>
                    <option value="Sem-IV"> Second Year Second Semester </option>
                    <option value="Sem-V"> Third Year First Semester </option>
                    <option value="Sem-VI"> Third Year Second Semester </option>
                    <option value="Sem-VII"> Fourth Year First Semester </option>
                    <option value="Sem-VIII"> Fourth Year Second Semester </option>
                    <option value="Sem-IX"> Fifth Year First Semester </option>
                    <option value="Sem-X"> Fifth Year Second Semester </option>
                </select>
                <br><br>
                <input type="submit" value="Submit">
        </div>        
    </form>           
    <?php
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
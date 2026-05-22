<?php
    session_start();
        
    $en = isset($_SESSION["ensession"]) ? $_SESSION["ensession"]:"";
    $mm = isset($_SESSION["mmsession"]) ? $_SESSION["mmsession"]:"";

    $stuusername = isset($_POST["stuusername"])? $_POST["stuusername"] : "";

    $stunamemm = isset($_POST["stunamemm"])? $_POST["stunamemm"] : "";
    $stunameen = isset($_POST["stunameen"])? $_POST["stunameen"] : "";
    $stunationality = isset($_POST["stunationality"])? $_POST["stunationality"] : "";
    $stureligion = isset($_POST["stureligion"])? $_POST["stureligion"] : "";
    $stutown = isset($_POST["stutown"])? $_POST["stutown"] : "";
    $sturegion = isset($_POST["sturegion"])? $_POST["sturegion"] : "";
    $stunrc = isset($_POST["stunrc"])? $_POST["stunrc"] : "";
    $birthday = isset($_POST["birthday"])? $_POST["birthday"] : "";
    $emailandphno = isset($_POST["emailandphno"])? htmlspecialchars($_POST["emailandphno"]): "";
    $Blood = isset($_POST["Blood"])? $_POST["Blood"] : "";
    $exam = isset($_POST["exam"])? $_POST["exam"] : "";
    $stuplace = isset($_POST["stuplace"])? $_POST["stuplace"] : "";
    $eduyear = isset($_POST["eduyear"])? $_POST["eduyear"] : "";
    $sem = isset($_POST["sem"])? $_POST["sem"] : "";

    $stufnamemm = isset($_POST["stufnamemm"])? $_POST["stufnamemm"] : "";
    $stufnameen = isset($_POST["stufnameen"])? $_POST["stufnameen"] : "";
    $sfnena = explode(" ", $stufnameen);
    $stufusername = strtolower(implode("", $sfnena));
    $stufnationality = isset($_POST["stufnationality"])? $_POST["stufnationality"] : "";
    $stufreligion = isset($_POST["stufreligion"])? $_POST["stufreligion"] : "";
    $stuftown = isset($_POST["stuftown"])? $_POST["stuftown"] : "";
    $stufregion = isset($_POST["stufregion"])? $_POST["stufregion"] : "";
    $stufnrc = isset($_POST["stufnrc"])? $_POST["stufnrc"] : "";
    $stufjobs = isset($_POST["stufjobs"])? $_POST["stufjobs"] : "";

    $stumnamemm = isset($_POST["stumnamemm"])? $_POST["stumnamemm"] : "";
    $stumnameen = isset($_POST["stumnameen"])? $_POST["stumnameen"] : "";
    $smnena = explode(" ", $stumnameen);
    $stumusername = strtolower(implode("", $smnena));
    $stumnationality = isset($_POST["stumnationality"])? $_POST["stumnationality"] : "";
    $stumreligion = isset($_POST["stumreligion"])? $_POST["stumreligion"] : "";
    $stumtown = isset($_POST["stumtown"])? $_POST["stumtown"] : "";
    $stumregion = isset($_POST["stumregion"])? $_POST["stumregion"] : "";
    $stumnrc = isset($_POST["stumnrc"])? $_POST["stumnrc"] : "";

    $conn = new mysqli("localhost", "root", "root", "highrise");

    $insertsd = "insert into studentdetails values('$stuusername', '$stunamemm', '$stunameen', '$stunationality', '$stureligion', '$stutown', '$sturegion', '$stunrc', '$birthday', '$emailandphno', '$Blood', '$exam', '$stuplace', '$eduyear', '$sem')";
    $conn->query($insertsd);

    $insertsf = "insert into studentfather values('$stuusername', '$stufnamemm', '$stufnameen', '$stufusername', '$stufnationality', '$stufreligion', '$stuftown', '$stufregion', '$stufnrc', '$stufjobs') ";
    $conn->query($insertsf);

    $insertsm = "insert into studentmother values('$stuusername', '$stumnamemm', '$stumnameen', '$stumusername', '$stumnationality', '$stumreligion', '$stumtown', '$stumregion', '$stumnrc')";
    $conn->query($insertsm);

    header("location: ../stuhomepage.php");
    
    
?>
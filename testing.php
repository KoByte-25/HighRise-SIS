<?php
    if( isset($_POST["upload"]))
    {
        $conn = new mysqli("localhost", "root", "root", "tutorial");

        $vname = $_FILES["myFile"]["name"];
        $target_dir = "testVideos/";

        $location = $target_dir . $vname;

        $insertQuery = "insert into videos(name, location) values ('$vname','$location')";

        if($conn->query($insertQuery))
        {
            move_uploaded_file($_FILES["myFile"]["tmp_name"], "./" . $location);
            header("Location: ./testing.php");  
        }
    }
?>
<!DOCTYPE html>
<head lang="en">
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data"> 
        <label> Enter a video file </label>
        <input type="file" name="myFile">
        <input type="submit" name="upload" value="Upload">
    </form>
</body>
</html>
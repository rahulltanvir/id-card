<?php 
 if(isset($_POST['btn'])){
    $stdname =$_POST['std_name'];
    $stdroll =$_POST['std_roll'];
    $stddob =$_POST['std_date'];
    $stdbg =$_POST['blood_group'];
    $gendata =$_POST['gen_data'];
    $stdimg =$_FILES['std_img']['name'];
    $tempname =$_FILES['std_img']['tmp_name'];
    move_uploaded_file($tempname, "img/".$stdimg);
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="card.css">
    <title>Document</title>
</head>
<body>
    <div class="id-card">
        <div class="imgarea">
            <img src="img/<?php if(isset($stdimg)){ echo $stdimg; } ?> " class="resize-img" alt="averter">   
        </div>
        <h4>Name : <?php if(isset($stdname)){ echo $stdname;} ?></h4>
        <h4>Roll : <?php if(isset($stdroll)){ echo $stdroll;} ?></h4>
        <h4>DOB :<?php if(isset($stddob)){ echo $stddob;} ?></h4>
        <h4>BG : <?php if(isset($stdbg)){ echo $stdbg;} ?></h4>
        <h4>Gender : <?php if(isset($gendata)){ echo $gendata;} ?></h4>
    </div>
    
</body>
</html>
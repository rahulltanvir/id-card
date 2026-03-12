<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="form main-form">
        <h1>Student ID Card </h1>
        <form action="card.php" method="POST" enctype="multipart/form-data">
            <label for="name"> Name</label>
            <input type="text" name="std_name" id="name" class="std-name"><br>
            <label for="roll">Roll</label>
            <input type="text" name="std_roll" id="roll" class="std-roll"><br>
            <label for="date">Date of Birth</label>
            <input type="date" name="std_date" id="date" class="std-dob"><br>
            <label for="blood">Blood Group</label>
            <input type="text" name="blood_group" id="blood">

            <label for="">Gender</label>
            <input type="radio"  name="gen_data" value="Male" id="male"><label for="male">Male</label>
            <input type="radio" name="gen_data" value="Female" id="female"><Label for="female">Female</Label><br>


            <input type="file" name="std_img" class="std-img">
            
            <input type="submit" name="btn" id="" value="Submit" class="btn ">
            
        </form>
    </div>
</body>
</html>
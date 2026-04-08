<?php
// add course to connect with the database

$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";

$data = mysqli_connect($host, $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['add_course']))
{
    $coursename = $_POST['coursename'];
    $description = $_POST['description'];

    $sql = "INSERT INTO courses (coursename, description) 
            VALUES ('$coursename', '$description')";

    $result = mysqli_query($data, $sql);

    if ($result) 
        { echo " Course Added Successfully"; }
    else {
      echo "Add Failed: " . mysqli_error($data);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        label {
                display: inline-block;
                text-align:right;
                padding-top: 10px;
                padding-bottom: 15px;
                margin-right:10px;
                font-weight:bold;
         }

            .div_dig {
                 background-color:skyblue;
                 width: 450px;
                 padding:25px 35px;
                 border-radius:8px;
                 margin:auto;
                 padding-bottom:70px;
                 padding-top: 70px;
                }

        input[type="submit"]:hover{
                     background:green;
                           }
    </style>
</head>
<body>
    
    <?php 
    include 'admin_sidebar.php';
    ?>  
    
    <div class="main-content">
        <center>
        <h1>Add Course</h1>

        <div class="div_dig">
            <form action="#" method="post">
                    <div> 
                        <label for="">Course Name</label>
                        <input type="text" name="coursename">
                    </div>
                    <div> 
                        <label for="">Description</label>
                        <textarea name="description" rows="4"></textarea>
                    </div>
                    <div>
                        <input type="submit" name="add_course" value="Add Course">
                    </div>
            </form>
        </div>
        </center>
    </div>
</body>
</html>

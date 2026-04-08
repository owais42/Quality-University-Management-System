<?php
// add teacher to connect with the database

$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";

$data = mysqli_connect($host, $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['add_teacher']))
{
    $username = $_POST['name'];
    $user_email = $_POST['email'];
    $user_phone = $_POST['phone'];
    $user_password = $_POST['password'];
    $usertype = "teacher"; 

    $sql = "INSERT INTO teacheruser (username, phone, email, usertype, password) 
            VALUES ('$username', '$user_phone', '$user_email', '$usertype', '$user_password')";

    $result = mysqli_query($data, $sql);

    if ($result) 
        { echo " Data Uploaded Successfully"; }
    else {
      echo "Upload Failed: " . mysqli_error($data);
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
        <h1>Add teacher</h1>

        <div class="div_dig">
            <form action="#" method="post">
                    <div> 
                        <label for="">username</label>
                        <input type="text" name="name">
                    </div>
                    <div> 
                        <label for="">email</label>
                        <input type="email" name="email">
                    </div>
                   <div> 
                        <label for="">Phone</label>
                        <input type="number" name="phone">
                    </div>
                   <div> 
                        <label for="">password</label>
                        <input type="password" name="password">
                    </div>
                    <div>
                        <input type="submit" name="add_teacher" value="Add teacher">
                    </div>
            </form>
        </div>
        </center>
    </div>
</body>
</html>

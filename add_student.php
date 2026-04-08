<?php
// add student to connect with the database

$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";

$data = mysqli_connect($host, $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['add_student']) && !empty(trim($_POST['name'])) && !empty(trim($_POST['email'])) && !empty(trim($_POST['phone'])) && !empty(trim($_POST['password']))) {
    $username = mysqli_real_escape_string($data, trim($_POST['name']));
    $user_email = mysqli_real_escape_string($data, trim($_POST['email']));
    $user_phone = mysqli_real_escape_string($data, trim($_POST['phone']));
$user_password = md5(trim($_POST['password'])); // Match login_check.php plain MD5
    $usertype = "student"; 

    $sql = "INSERT INTO studentuser (username, phone, email, usertype, password) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($data, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $username, $user_phone, $user_email, $usertype, $user_password);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: view_student.php?success=1");
        exit;
    } else {
        $error = "Insert failed: " . mysqli_error($data);
    }
    mysqli_stmt_close($stmt);
} else {
    $error = "All fields are required!";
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
                }

        input[type="submit"]:hover{
                     background:green;
                           }
    </style>
     
</head>
<body>
    
    <?php 
    include'admin_sidebar.php';
    ?>  
    
    
<div class="main-content">
        <center>
        <h1>Add student </h1>

        <div class="div_dig">
            <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
<form action="add_student.php" method="post">
                    <div> 
                        <label for="">username</label>
                        <input type="text" name="name" required>
                    </div>
                    <div> 
                        <label for="">email</label>
                        <input type="email" name="email" required>
                    </div>
                   <div> 
                        <label for="">Phone</label>
                        <input type="number" name="phone" required>
                    </div>
                   <div> 
                        <label for="">password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <input type="submit" name="add_student" value="Add student">
                    </div>
            </form>
        </div>

        </center>

    </div>
</body>
</html>
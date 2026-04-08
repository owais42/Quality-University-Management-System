<!-- view student  to connect with the database -->
<?php
session_start();
    if(!isset($_SESSION['username']))
    {
        header("location:login.php");
     }
    elseif($_SESSION['username']=='student')
    {
         header("location:login.php");
    }
$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";
$data = mysqli_connect($host, $user, $password, $db);
 $sql="SELECT * from studentuser";
 $result = mysqli_query($data, $sql);

?>
  <!--the html code --> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin dashboard</title>
    <link rel="stylesheet" href="admin.css">

     
</head>
<body>
    
    <?php 
    include'admin_sidebar.php';
    ?>  
    
    
<div class="main-content">
        <center>
            <br>
            <br>
        <h1>Student Data</h1>
       
        <table border="1px">
            <tr>
                        <th style="padding: 20px; font: size 16px; ">Username</th>
                        <th style="padding: 20px; font: size 16px; ">Email</th> 
                        <th style="padding: 20px; font: size 16px; ">Phone</th>
                        <th style="padding: 20px; font: size 16px; ">Password</th>
                        <th style="padding: 20px; font: size 16px; ">Delete</th>
            </tr>

             <?php
            while($info=$result->fetch_assoc())
                {
            ?>

            <tr>
                    <td style="padding: 20px;"> 
                         <?php  echo "{$info['username']}"; ?>
                    </td>
                    <td style="padding: 20px;">
                          <?php  echo "{$info['email']}"; ?>
                    </td>
                     <td style="padding: 20px;">
                        <?php  echo "{$info['phone']}"; ?>
                     </td>
                    <td style="padding: 20px;">
                        <?php  echo "{$info['password']}"; ?>
                    </td>
                    <td style="padding: 20px;">
                        <?php  echo "<a href='delete.php?student_id={$info['id']}'>Delete</a>"; ?>

                    </td>
            </tr>
            <?php
                }
              ?>

        </table>
        </center>

    </div>
</body>
</html>
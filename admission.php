<!-- admission to connect with the database and check the  credentials-->
<?php
session_start();
if(!isset($_SESSION['username']))
    {
        header("loaction:login.php");
     }
    elseif($_SESSION['username']=='student')
    {
         header("loaction:login.php");
    }
$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";
$data = mysqli_connect($host, $user, $password, $db);
 $sql="SELECT * from admission";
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
         include'admin_sidebar.php'

    ?>


<div class="main-content">
        <center>
        <h1>Applied For Admission</h1>
        <br>
        <table  border="2px">
            <tr>
                <th style="padding: 20px; font: size 16px; ">ID</th>
                <th  style="padding: 20px; font: size 16px; ">full_name</th>
                <th style="padding: 20px; font: size 16px; ">email</th>
                <th style="padding: 20px; font: size 16px; ">phone</th>
                <th style="padding: 20px; font: size 16px; ">message</th>
     
            </tr>
            <?php
            while($info=$result->fetch_assoc())
                {

               
            ?>

            <tr>
               <td style="padding: 20px;">
                <?php  echo "{$info['ID']}";  ?>
                </td> 
               <td style="padding: 20px;">
                <?php  echo "{$info['full_name']}"; ?>
                 </td> 
               <td style="padding: 20px;"> 
               <?php  echo "{$info['email']}"; ?>
               </td> 
               <td style="padding: 20px;">
               <?php  echo "{$info['phone']}"; ?>
                </td> 
               <td style="padding: 20px;"> 
               <?php  echo "{$info['message']}"; ?>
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
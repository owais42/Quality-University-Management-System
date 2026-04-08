<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login Form </title>
     <!-- CSS connected properly -->
    <link rel="stylesheet"  href="stylelogin.css" >
</head>
<body>
    
    <center>
        <div class="form_deg">
            <center class="title_deg">
                Login Form
                <!-- display login message which is show on screen -->
                <h4>
                    <?php
                       error_reporting(0);
                       session_start();
                       session_destroy();
                       echo $_SESSION['loginMessage'];
                    ?>
                </h4>
            </center>
            
            <form action="login_check.php" , method="post"> 
                <div class="form_degsin">
                    <label for="username"> username</label>
                    <input type="text"  name="username">
                </div>
                <div class="input-group">
                    <label for="password">password</label>
                    <input type="password"  name="password">
                </div>
                <div class="input-group"> 
                     <button type="submit">Login</button>
                </div>

            </form>
        </div>
    </center>
</body>
</html>
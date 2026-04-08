<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="admin.css">

</head>
<body>
    <!-- Reuse sidebar or simple header for teacher -->
    <header class="header">
        <a href="teacherhome.php">Teacher Dashboard - Welcome <?php echo $_SESSION['username']; ?></a>
        <div class="logout"> 
             <a href="logout.php">Logout</a>
        </div>
    </header>
    
    <div class="main-content">
        <center>
            <br><br>
        <h1>Teacher Dashboard</h1>
        <p>Your courses and students will appear here.</p>
        <!-- Future: list assigned courses etc. -->
        </center>
    </div>
</body>
</html>

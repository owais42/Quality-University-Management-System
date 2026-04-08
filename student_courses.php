<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['username']!='student') {
    header("location:login.php");
    exit;
}
$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";
$data = mysqli_connect($host, $user, $password, $db);
$sql="SELECT * FROM courses ORDER BY coursename";
$result = mysqli_query($data, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Student Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="header">
        <a href="studenthome.php">Student Dashboard</a>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <aside>
        <ul>
            <li><a href="studenthome.php">Dashboard</a></li>
            <li><a href="student_courses.php">All Courses</a></li>
            <li><a href="student_results.php">My Results</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <h1>Available Courses</h1>
        <p>Welcome <?php echo $_SESSION['username']; ?>. Browse courses below:</p>
        
        <?php if(mysqli_num_rows($result) > 0): ?>
        <table border="1px" style="width:100%; margin-top:20px;">
            <tr>
                <th style="padding:15px;">Course Name</th>
                <th style="padding:15px;">Description</th>
            </tr>
            <?php while($course = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td style="padding:15px; font-weight:bold;"><?php echo htmlspecialchars($course['coursename']); ?></td>
                <td style="padding:15px;"><?php echo htmlspecialchars($course['description']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <p>No courses available yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>

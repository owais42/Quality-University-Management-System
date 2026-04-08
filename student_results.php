<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['username']!='student') {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - Student Dashboard</title>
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
        <h1>My Results</h1>
        <p>Welcome <?php echo $_SESSION['username']; ?>.</p>
        <p>Results will appear here once grades are assigned by teachers.</p>
        
        <table border="1px" style="width:100%; margin-top:20px;">
            <tr>
                <th style="padding:15px;">Course</th>
                <th style="padding:15px;">Grade</th>
                <th style="padding:15px;">Status</th>
            </tr>
            <tr>
                <td style="padding:15px;" colspan="3">No results yet. Enroll in courses to see grades!</td>
            </tr>
        </table>
    </div>
</body>
</html>

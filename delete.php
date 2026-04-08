<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";

$data = mysqli_connect($host, $user, $password, $db);


if(isset($_GET['student_id'])) {
  $id = $_GET['student_id'];
  $sql="DELETE FROM studentuser WHERE id='$id'";
  $result = mysqli_query($data, $sql);
} elseif(isset($_GET['teacher_id'])) {
  $id = $_GET['teacher_id'];
  $sql="DELETE FROM teacheruser WHERE id='$id'";
  $result = mysqli_query($data, $sql);
} elseif(isset($_GET['course_id'])) {
  $id = $_GET['course_id'];
  $sql="DELETE FROM courses WHERE id='$id'";
  $result = mysqli_query($data, $sql);
} else {
  $result = false;
}
if($result)
    {
        header("Location: view_student.php");
        exit;
    }

?>
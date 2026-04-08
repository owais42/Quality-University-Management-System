<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";

$data = mysqli_connect($host, $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $data_name    = $_POST['full_name'];
    $data_email   = $_POST['email'];
    $data_phone   = $_POST['phone'];
    $data_message = $_POST['message'];

    $sql = "INSERT INTO admission (full_name, email, phone, message)
            VALUES ('$data_name', '$data_email', '$data_phone', '$data_message')";

    $result = mysqli_query($data, $sql);

    if ($result) {
        $_SESSION['success_message'] = "Your application submitted successfully!";
    } else {
        $_SESSION['success_message'] = "Submission failed!";
    }

    header("Location: index.php");
    exit();
}
?>

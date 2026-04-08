<!-- login to connect with the database and check user credentials-->
<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "universityproject";

$data = mysqli_connect($host, $user, $password, $db);

// Check connection
if ($data === false) {
    die("Connection error: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($data, $sql);

    //  Check query execution
    if (!$result) {
        die("Query Error: " . mysqli_error($data));
    }

    //Check user exists
    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_array($result);

        if ($row["USERTYPE"] == "admin") {
            session_start();
            $_SESSION["username"] = $row["USERNAME"];
            header("location: adminhome.php");
            exit;
        } elseif ($row["USERTYPE"] == "student") {
            session_start();
            $_SESSION["username"] = $row["USERNAME"];
            header("location: studenthome.php");
            exit;
        } elseif ($row["USERTYPE"] == "teacher") {
            session_start();
            $_SESSION["username"] = $row["USERNAME"];
            header("location: teacherhome.php");
            exit;
        }
//I write this code to show massage on the screen if the username or password is invalid
    } else {        session_start();
                    $message = "Invalid username or password";
                    $_SESSION ['loginMessage'] = $message;
                    header("location: login.php");
       
    
             }
}
?>

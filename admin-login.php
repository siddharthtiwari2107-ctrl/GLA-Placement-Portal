<?php
session_start();
include("db.php");

if(isset($_POST['username'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin 
            WHERE username='$username' 
            AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $_SESSION['admin'] = $username;
        header("Location: admin-dashboard.php");
        exit();

    } else {
        echo "<h3>Invalid Admin Credentials</h3>";
        echo "<a href='admin.html'>Back to Login</a>";
    }
}
?>


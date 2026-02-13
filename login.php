<?php
session_start();
include("db.php");

if(isset($_POST['email'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students 
            WHERE email='$email' AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];

        header("Location: dashboard.php");
        exit();

    } else {
        echo "Invalid Email or Password";
    }

    $conn->close();
}
?>


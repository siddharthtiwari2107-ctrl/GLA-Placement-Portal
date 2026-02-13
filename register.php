<?php
include("db.php");

if(isset($_POST['name'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $department = $_POST['department'];

    $sql = "INSERT INTO students (name, email, password, department)
            VALUES ('$name', '$email', '$password', '$department')";

    if($conn->query($sql) === TRUE){
        echo "<h2>Registration Successful</h2>";
        echo "<a href='login.html'>Go to Login</a>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>

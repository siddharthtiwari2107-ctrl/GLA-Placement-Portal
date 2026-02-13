<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.html");
    exit();
}

$student_id = $_SESSION['student_id'];
$company_id = $_GET['company_id'];

/* CHECK IF ALREADY APPLIED */
$check = $conn->query("SELECT * FROM applications 
                       WHERE student_id='$student_id' 
                       AND company_id='$company_id'");

if($check->num_rows > 0){
    echo "<h3>You have already applied for this company.</h3>";
    echo "<a href='dashboard.php'>Back to Dashboard</a>";
} else {

    $sql = "INSERT INTO applications (student_id, company_id)
            VALUES ('$student_id', '$company_id')";

    if($conn->query($sql)){
        echo "<h3>Applied Successfully</h3>";
        echo "<a href='dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error";
    }
}

$conn->close();
?>

<?php
$conn = new mysqli("localhost", "root", "", "placement_portal");

if ($conn->connect_error) {
    die("Connection failed");
} else {
    echo "Database Connected Successfully";
}
?>

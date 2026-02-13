<?php
session_start();
include("db.php");

/* PROTECT PAGE */
if(!isset($_SESSION['admin'])){
    header("Location: admin.html");
    exit();
}

/* GET REAL DATA */
$total_students = $conn->query("SELECT COUNT(*) as total FROM students")
                        ->fetch_assoc()['total'];

$total_applications = $conn->query("SELECT COUNT(*) as total FROM applications")
                           ->fetch_assoc()['total'];

$companies = $conn->query("SELECT * FROM companies");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">Admin Dashboard</span>
    <a href="admin-logout.php" class="btn btn-outline-light">Logout</a>
  </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="card p-4 mb-4">
        <h4>Total Registered Students</h4>
        <p><?php echo $total_students; ?></p>
    </div>

    <div class="card p-4 mb-4">
        <h4>Total Applications</h4>
        <p><?php echo $total_applications; ?></p>
    </div>

    <div class="card p-4">
        <h4>Companies</h4>
        <ul>
            <?php while($row = $companies->fetch_assoc()) { ?>
                <li><?php echo $row['name']; ?> - <?php echo $row['package']; ?></li>
            <?php } ?>
        </ul>
    </div>

</div>

</body>
</html>

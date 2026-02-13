<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.html");
    exit();
}

$result = $conn->query("SELECT * FROM companies");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Welcome, <?php echo $_SESSION['student_name']; ?></h2>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <h4>Available Companies</h4>

    <table class="table table-bordered">
        <tr>
            <th>Company</th>
            <th>Package</th>
            <th>Location</th>
            <th>Apply</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['package']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td>
                <a href="apply.php?company_id=<?php echo $row['id']; ?>" 
                   class="btn btn-primary">Apply</a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>

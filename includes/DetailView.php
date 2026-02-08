<?php

session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}
require 'db.inc.php';

if(!isset($_GET['emp_id'])){
    header("Location: Read.php");
    exit();
}

$emp_id = (int)$_GET['emp_id'];

$sql="SELECT * FROM employee WHERE emp_id = ?;";
$stmt= mysqli_prepare($conn,$sql);
$stmt->bind_param('i',$emp_id);
$stmt->execute();

$result = mysqli_stmt_get_result($stmt);
$employee = mysqli_fetch_assoc($result);

if(!$employee){
    header("Location: Read.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Detail</title>
    <link rel="stylesheet" href="../public/stylesheet/style.css">

</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Employee Detail</h2>
            <a href="Read.php" class="btn logout">Back</a>
        </div>

        <div class="detail-card">
            <div>
                <div class="detail-row">
                    <span>ID</span>
                    <strong><?= htmlspecialchars($employee['emp_id']);?></strong>
                </div>
                <div class="detail-row">
                    <span>Name</span>
                    <strong><?= htmlspecialchars($employee['Name']);?></strong>
                </div>
                <div class="detail-row">
                    <span>Email</span>
                    <strong><?= htmlspecialchars($employee['Email']);?></strong>
                </div>
                <div class="detail-row">
                    <span>Dept</span>
                    <strong><?= htmlspecialchars($employee['Dept']);?></strong>
                </div>
                <div class="detail-row">
                    <span>Sal</span>
                    <strong><?= htmlspecialchars($employee['Sal']);?></strong>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


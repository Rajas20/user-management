<?php

require 'db.inc.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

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
    <div class="detail-wrapper">
        <div class="detail-header">
            <h2>Employee Detail</h2>
            <a href="Read.php" class="btn logout">Back</a>
        </div>

        <div class="profile-container">
            <div class="profile-left">
                <div class="profile-avatar">
                    <?= strtoupper(substr($employee['Name'], 0, 1)); ?>
                </div class="detail-info">
                <h3 class="profile-name">
                    <?= htmlspecialchars($employee['Name']);?>
                </h3>
                <p class="profile-id">
                    Employee ID: #<?= htmlspecialchars($employee['emp_id']);?>
                </p>
            </div>

            <div class="profile-right">
                <div class="detail-box">
                    <span>Email</span>
                    <strong><?= htmlspecialchars($employee['Email']);?></strong>
                </div>
                <div class="detail-box">
                    <span>Department</span>
                    <strong class="dept-pill" ><?= htmlspecialchars($employee['Dept']);?></strong>
                </div>
                <div class="detail-box">
                    <span>Salary</span>
                    <strong class="Salary"><?= htmlspecialchars($employee['Sal']);?></strong>
                </div>
            </div>
        </div>
    </div>



</body>
</html>


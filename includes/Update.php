<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require 'db.inc.php';

if(!isset($_GET['emp_id'])){
    header("Location: Read.php");
}

$emp_id = (int)$_GET['emp_id'];

$sql="Select * FROM employee WHERE emp_id=?;";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i',$emp_id);
$stmt->execute();

$result= mysqli_stmt_get_result($stmt);
$employee = mysqli_fetch_assoc($result);

if (!$employee) {
    header("Location: Read.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Dept = $_POST['Dept'];
    $Sal = $_POST['Sal'];

    if (empty($Name) || empty($Email) || empty($Dept) || empty($Sal)) {
        $error = "All fields are required";
    } else {
        $updateSql = "UPDATE employee SET Name = ?, Email = ?, Dept = ?, Sal = ? WHERE emp_id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param('sssii',$Name,$Email,$Dept,$Sal,$emp_id);
        

        if ($updateStmt->execute()) {
            $_SESSION['success_message']="Employee updated successfully";
            header("Location: Read.php");
            exit();
        } else {
            $error = "Failed to update employee";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>

    <link rel="stylesheet" href="../public/stylesheet/style.css"></head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Edit Employee</h2>
            <a href="Read.php" class="btn logout">Back to List</a>
        </div>

        <?php 
        if(isset($error)){ ?>
            <p style="color:red"><?= htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="POST" class="employee-form" action="">
            <div class="form-group">
                <label for="Name">Name</label>
                <input type="text" name="Name" value="<?=htmlspecialchars($employee['Name']); ?>" >
            </div>
            <div class="form-group">
                <label for="Email">Email</label>
                <input type="text" name="Email" value="<?=htmlspecialchars($employee['Email']); ?>" >
            </div>
            <div class="form-group">
                <label for="Dept">Dept</label>
                <input type="text" name="Dept" value="<?=htmlspecialchars($employee['Dept']); ?>" >
            </div>
            <div class="form-group">
                <label for="Sal">Sal</label>
                <input type="number" name="Sal" value="<?=htmlspecialchars($employee['Sal']); ?>" >
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Update Employee</button>
            </div>
            
        </form>
    </div>

</body>
</html>
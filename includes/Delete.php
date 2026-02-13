<?php


require "db.inc.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if(!isset($_GET['emp_id'])){
    header("Location: Read.php");
}

$emp_id = (int)$_GET['emp_id'];

$sql = "DELETE FROM employee WHERE emp_id=? ;";
$stmt = mysqli_prepare($conn,$sql);
$stmt-> bind_param('i',$emp_id);
$stmt->execute();

mysqli_stmt_close($stmt) ;

if ($stmt->execute()) {

    $_SESSION['toastr'] = [
        'type' => 'success',
        'message' => 'Employee deleted successfully'
    ];
    header("Location: Read.php");
    exit();

}

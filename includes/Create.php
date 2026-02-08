<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require "db.inc.php";

if($_SERVER['REQUEST_METHOD']==="POST"){
    $Name=$_POST['Name'];
    $Email=$_POST['Email'];
    $Dept=$_POST['Dept'];
    $Sal=$_POST['Sal'];

    if(empty($Name) || empty($Email) || empty($Dept) || empty($Sal)){
        $error = "ALL FIELDS ARE REQUIRED";
    }else{
        $sql="INSERT INTO employee(Name,Email,Dept,Sal) VALUES(?,?,?,?);";
        $stmt = $conn->prepare($sql);
        if(!$stmt){
            die("Prepare Failed");
        }
        $stmt->bind_param('sssi',$Name,$Email,$Dept,$Sal);
        if($stmt->execute()){
            header("Location: Read.php");
        }else{
            $error="Failed to add emplyee";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee</title>

    <link rel="stylesheet" href="../public/stylesheet/style.css">
</head>
<body>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Add Employee</h2>
            <a href="Read.php" class="btn logout">Back to List</a> 
        </div>     
        
        <form class="employee-form" method="POST" action="">
            <div class="form-group">
                <label for="Name">Name</label>
                <input type="text" name="Name" required>
            </div> 
            <div class="form-group">
                <label for="Email">Email</label>
                <input type="text" name="Email" required>
            </div>
            <div class="form-group">
                <label for="Dept">Dept</label>
                <input type="text" name="Dept" required>
            </div>
            <div class="form-group">
                <label for="Sal">Salary</label>
                <input type="number" name="Sal" required>
            </div>         
            <br>
            <div class="form-actions">
                <button type="submit" class="btn">Add Employee</button>
            </div>       
        </form>
        
        
    </div>
</body>
</html>

<!-- session_start();
require 'db.inc.php';

//security check
if(!isset($_SESSION['user_id'])){
    exit();
}


if(!empty($_POST['Name']) &&
    !empty($_POST['Email']) &&
    !empty($_POST['Dept']) &&
    !empty($_POST['Sal']) 
){
    $Name=$_POST['Name'];
    $Email=$_POST['Email'];
    $Dept=$_POST['Dept'];
    $Sal=$_POST['Sal'];

    $query= "INSERT INTO employee(Name,Email,Dept,Sal) values(?,?,?,?) ;";
    $stmt=$conn->prepare($query);
    $stmt->bind_param("sssi",$Name,$Email,$Dept,$Sal);
    if($stmt->execute()){
        $response["success"]=true;
    }
    $stmt->close();


}
 -->

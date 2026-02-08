<?php

require "includes/db.inc.php";


$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username= $_POST['username'];
    $password= $_POST['password'];

    if(empty($username) || empty($password)){
        $error = "All fields are required";
    }else {
        $checkSql = "SELECT u_id FROM users WHERE username=?;";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param('s',$username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if($checkStmt->num_rows>0){
            $error = "UserName Already Exist";
        }else{
            $hashedpassword = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password) VALUES(?,?);";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ss",$username,$hashedpassword);

            if($stmt->execute()){
                $_SESSION['success_message'] = "Account created successfully";
                header("Location: /User_Management/index.php");
                exit();
            }else{
                $error = "Signup Failed";
            }
        }
    }
}    
?>

    
    


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    <link rel="stylesheet" href="./public/stylesheet/style.css">
</head>

<body>

    <div class="login-container">
        <h2>Signup Page</h2>

        <?php if (!empty($error)) { ?>
            <p style="color:red;"><?= htmlspecialchars($error); ?></p>
        <?php } ?>

        <?php if (!empty($success)) { ?>
            <p style="color:green;"><?= htmlspecialchars($success); ?></p>
        <?php } ?>

        <form action="" method="post">
            <label for="username">Enter Username</label>
            <input type="text" name="username" required>

            <label for="password">Enter Password</label>
            <input type="password" name="password" required>

            <button type="submit">Signup</button>
        </form>


    </div>

</body>
</html>

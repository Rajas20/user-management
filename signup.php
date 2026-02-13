<?php

require "includes/db.inc.php";


$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username= $_POST['username'];
    $password= $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($username) || empty($password) || empty($confirm_password)){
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
            if($confirm_password !== $password){
                $error = "Passwords do not match";
            }
            else{
                $hashedpassword = password_hash($password, PASSWORD_DEFAULT);
                $query = "INSERT INTO users (username, password) VALUES(?,?);";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ss",$username,$hashedpassword);

                if($stmt->execute()){
                    $_SESSION['toastr'] = [
                        'type' => 'success',
                        'message' => 'Account created successfully'
                    ];
                    header("Location: index.php");
                    exit();

                }else{
                    $error = "Signup Failed";
                }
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


    <!-- toastr -->
    <!-- jQuery (required) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Toastr CSS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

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

            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit">Signup</button>
        </form>

        <p>
            Have an Account?
            <a href="index.php">Login</a>
        </p>


    </div>

    <script>
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "3000"
    };
    </script>

    <?php if (isset($_SESSION['toastr'])): ?>
    <script>
    toastr.<?= $_SESSION['toastr']['type']; ?>(
        "<?= $_SESSION['toastr']['message']; ?>"
    );
    </script>
    <?php unset($_SESSION['toastr']); ?>
    <?php endif; ?>


</body>
</html>

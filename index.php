<?php
session_start();
?>
<?php if (isset($_SESSION['success_message'])): ?>
    <script>
        alert("<?= $_SESSION['success_message']; ?>");
    </script>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>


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
        <h2>Login Page</h2>
        <?php
        if(isset($_GET['error']) && $_GET['error']=="invalid"){
            echo "<p style='color:red;'>Invalid Username or Password</p>";
        }
        ?>

        <form  action="includes/login.php" method="post">
            <label for="username">Enter Username</label>
            <input type="text" name="username" required>

            <label for="password">Enter Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p>
            New user?
            <a href="signup.php">Create an Account</a>
        </p>         
    </div>
    <br>


</body>
</html>

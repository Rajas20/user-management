<?php
require "includes/db.inc.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    <!-- Toastr CSS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
    <link rel="stylesheet" href="./public/stylesheet/style.css">

   

</head>

<body>

    <div class="login-container">
        <h2>Login Page</h2>
        
        <form  action="includes/login.php" method="post">
            <label for="username">Enter Username</label>
            <input type="text" name="username" required>

            <label for="password">Enter Password</label>
            <input type="password" name="password" pattern="[^\s]*" required>

            <button type="submit">Login</button>
        </form>

        <p>
            New user?
            <a href="signup.php">Create an Account</a>
        </p>         
    </div>
    <br>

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


    <!-- toastr -->
    <!-- jQuery (required) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
     <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</body>
</html>

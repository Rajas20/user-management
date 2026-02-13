<?php

require_once 'db.inc.php';

// if (isset($_SESSION['user_id'])){
//     header("Location: Read.php");
//     exit();
// }

if(!isset($_POST['username']) || !isset($_POST['password'])){
    
    exit();
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$sql = "SELECT u_id, username, password FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1){
    $user = mysqli_fetch_assoc($result);
        
    // var_dump($password);
    // var_dump($user['password']);
    // var_dump(password_verify($password, $user['password']));
    // die();

    if(password_verify($password, $user['password'])){
        session_start();
        $_SESSION['user_id'] = $user['u_id'];
        $_SESSION['username'] = $user['username'];

        $_SESSION['toastr'] = [
            'type' => 'success',
            'message' => 'Login successful'
        ];
        
        header("Location: Read.php");
        exit();
    }
}
$_SESSION['toastr'] = [
    'type' => 'error',
    'message' => 'Invalid username or password'
];








// if(!empty($_POST['username']) && !empty($_POST['password'])){
//     $username=$_POST['username'];
//     $password=$_POST['password'];

//     $query= "SELECT * FROM users where username=?;";
//     $stmt=$conn->prepare($query);

//     $stmt->bind_param("s",$username);
//     $stmt->execute();
//     $stmt->store_result();

//     if($stmt->num_rows===1){
//         $stmt->bind_result($user_id,$hashedpassword);
//         $stmt->fetch();

//         if(password_verify($password,$hashedpassword)){
//             $_SESSION['user_id'] = $user_id;
//             $response["success"] = true; 
//         }
//     }

//     $stmt->close();

// }
// else{
//     header("Location: ../index.php");
//     exit();
// }

//echo json_encode($response);
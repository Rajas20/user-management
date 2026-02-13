<?php

require_once 'db.inc.php';



if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}


$sql="SELECT * FROM employee;";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("SQL ERROR: ".mysqli_error($conn));
}

if(isset($_SESSION['success_message'])){
    alert($_SESSION['success_message']);
    unset($_SESSION['success_message']);
}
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
    <title>Employee Records</title>

    <link rel="stylesheet" href="../public/stylesheet/style.css?v=<?= time(); ?>">

    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <!-- Toastr CSS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

    
</head>
<body>

    <div id="fixed-user-bar">
        <div class="user-menu">
            <button class="user-btn">
                <i class="fa-solid fa-user"></i>
                <span class="username">
                    <?= htmlspecialchars($_SESSION['username']) ?>
                </span>
                <i class="fa-solid fa-caret-down"></i>
            </button>

            <div class="user-dropdown">
                <a href="logout.php" onclick="return confirm('Are you sure you want to logout?')">
                    Logout
                </a>
            </div>
        </div>
    </div>



    <div class="dashboard-container">        
        <div class="dashboard-header">
            <h2>Employee Details</h2>

            <div class="header-actions">
                <a href="Create.php" class="btn">Add Employee</a> 
            </div>            
        </div>    

        <div class="table-search">
            <input type="text"
                id="searchInput"
                placeholder="Search employee by name..."
                onkeyup="searchEmployee()">
        </div>


        <table>
            <thead>
                <tr>
                    <th>Sr. No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Deptartment</th>
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
            </thead>
            
            <tbody>
                <?php 
                if(mysqli_num_rows($result)>0){
                    $sr = 1;
                    while ($row=mysqli_fetch_assoc($result)) { ?>    
                    <tr>
                        <td><?=$sr++; ?></td>
                        <td><?=htmlspecialchars($row['Name']); ?></td>
                        <td><a href="mailto:<?=htmlspecialchars($row['Email']); ?>"><?=htmlspecialchars($row['Email']); ?></a></td>
                        <td><?=htmlspecialchars($row['Dept']); ?></td>
                        <td><?=htmlspecialchars($row['Sal']); ?></td>
                        <td>
                            <div class="action-icons">
                                <a href="DetailView.php?emp_id=<?= $row['emp_id'] ?>" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a href="Update.php?emp_id=<?= $row['emp_id'] ?>" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <a href="Delete.php?emp_id=<?= $row['emp_id'] ?>"
                                    title="Delete"
                                    onclick="return confirm('Are you sure you want to delete this employee?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                            
                        </td>
                    </tr>
                            
                <?php }
                } else {
                ?>
                    <tr>
                        <td colspan="5">No Employee Found</td>
                    </tr>
                <?php } ?>
            </tbody>
            
        </table>
    </div>

    <script>
    function searchEmployee() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("table tbody tr");

        rows.forEach(row => {
            let nameCell = row.cells[1].textContent.toLowerCase();
            row.style.display = nameCell.includes(input) ? "" : "none";
        });
    }
    </script>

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


<!-- // session_start();
// require 'db.inc.php';

// //security check
// if(!isset($_SESSION['user_id'])){
//     exit();
// }

// $query= "SELECT emp_id, Name, Email, Dept, Sal FROM employee ;";
// $result=$conn->query($query);


// if($result->num_rows>0){
//     while($row = $result->fetch_assoc()){
//         echo "<tr>
//             <td>". htmlspecialchars($row['Name'])."</td>
//             <td>". htmlspecialchars($row['Email'])."</td>
//             <td>". htmlspecialchars($row['Dept'])."</td>
//             <td>". htmlspecialchars($row['Sal'])."</td>
//             <td>
//                 <button onclick='editEmployee({row['id']})'>Edit</button> 
//                 <button onclick='deleteEmployee({row['id']})'>Delete</button> 
//             </td>
//         </tr>";
//     }
// }else{
//     echo "<tr><td colspan='4'>No Records Found</td></tr>";;
// } -->
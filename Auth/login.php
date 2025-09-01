<?php
include(__DIR__."/../DataBase/db.php");
/*select admins*/
$count = 0;
if(isset($_POST["btn"])){
    
    $username = $_POST["username"];
    $password = $_POST["password"];
    $query = "SELECT * FROM admins WHERE username = '$username' and `password` = '$password'";
    $result = mysqli_query($connect, $query);
    $count = mysqli_num_rows($result);
    if($count > 0){
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = $admin['role'];
       header("Location: /NTI_Project/");
         exit;   
    }
}
?>
<?php include_once(__DIR__."/../Auth/loginBody.php");?>

<?php if($count > 0){?>
            <div class="d-flex justify-content-center">
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center text-center w-75 h-50" role="alert">
            <svg class="bi flex-shrink-0 me-2" role="img" aria-label="Success:">
                <use xlink:href="#check-circle-fill"/>
            </svg>
            <div class="">
                Login successfully
            </div>
        </div>
        </div>
<?php }?>

<div class="container-fluid vh-100 d-flex justify-content-center align-items-center">    
    <div style="width:40%;">
        <h1 class="text text-center text-light mb-4">Login Page</h1>
        
        <div class="card bg-dark text-light shadow-lg rounded-3" style="background: linear-gradient(to top, #ffcc00, #ffb200, #ff8800);">
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">User Name</label>
                        <input type="text" name="username" id="username" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>

                    <button name="btn" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__."/../Shared/closePage.php");?>
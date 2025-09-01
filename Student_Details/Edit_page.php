<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM student_details WHERE id=$id";
    $result = mysqli_query($connect, $query);

    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $student_details = mysqli_fetch_assoc($result); 
    }
}
/*Edit Data*/
if(isset($_POST["btn"])){
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $student_id = $_POST["student_id"];   
    $query = "UPDATE student_details 
    SET email='$email',
        phone='$phone',
        student_id='$student_id'       
    WHERE id=$id";

    $result = mysqli_query($connect, $query);
    if($result){
        header("Location: http://localhost:8080/NTI_Project/Student_Details/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Edit student_details Data</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">                            
                <tr>
                    <td><label for="nm"></label>Email</td>
                    <td> <input type="text" name="email" id="nm" value="<?=$student_details['email']?>"></td>
                </tr>
                <tr>
                    <td><label for="phone">Phone</label></td>
                    <td><input type="text" name="phone" id="phone" value="<?=$student_details['phone']?>"></td>
                </tr>                
                <tr>
                    <td><label for="student_id">Student_Id</label></td>
                    <td><input type="text" name="student_id" id="student_id" value="<?=$student_details['student_id']?>"></td>
                </tr>                
                <tr>
                    <td colspan="2" class="text-center">
                        <button name="btn" class="btn btn-primary w-100">Save</button>
                    </td>
                </tr>
            </tbody>
        </table>             
        </form>
        </div>   
                         
    </div>   

</div>









<?php include_once(__DIR__."/../Shared/closePage.php");?>
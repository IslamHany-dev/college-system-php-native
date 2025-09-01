<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM departments WHERE id=$id";
    $result = mysqli_query($connect, $query);

    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $departments = mysqli_fetch_assoc($result); 
    }
}
/*Edit Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];     
    $query = "UPDATE departments 
    SET name='$name'              
    WHERE id=$id";

    $result = mysqli_query($connect, $query);
    if($result){
        header("Location: http://localhost:8080/NTI_Project/Departments/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Edit Departments's Data</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="name">Course_Name</label></td>
                    <td>
                        <input type="text" id="name" name="name" value="<?=$departments['name']?>">
                    </td>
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
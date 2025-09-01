<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*Add Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];
    $cost = $_POST["cost"];
    $hourse = $_POST["hourse"];

    $query = "INSERT INTO courses(name,cost,hourse) 
    VALUES  ('$name',$cost,'$hourse')";

    $result = mysqli_query($connect, $query);    
    if($result){
        header("Location: http://localhost:8080/NTI_Project/Courses/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Add New Courses</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="name">Course Name</label></td>
                    <td><input type="text" name="name" id="name" value=""></td>
                </tr>
                <tr>
                    <td><label for="cost"></label>Cost</td>
                    <td> <input type="number" min="0" name="cost" id="cost" value=""></td>
                </tr>
                <tr>
                    <td><label for="hourse">Hours</label></td>
                <td><input type="text" name="hourse" id="hourse" value=""></td>
                </tr>                
                <tr ><td colspan="2" class="text-center"><button name="btn" class="btn btn-primary w-100">Save</button></td></tr>
            </tbody>
            </table>             
        </form>
        </div>   
                         
    </div>   

</div>

<?php include_once(__DIR__."/../Shared/closePage.php");?>
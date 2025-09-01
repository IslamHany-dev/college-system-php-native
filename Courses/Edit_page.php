<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM courses WHERE id=$id";
    $result = mysqli_query($connect, $query);

    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $courses = mysqli_fetch_assoc($result); 
    }
}
/*Edit Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];
    $cost = $_POST["cost"];
    $hourse = $_POST["hourse"];   
    $query = "UPDATE courses 
    SET name='$name',
        cost=$cost,
        hourse='$hourse'        
    WHERE id=$id";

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
    <h1 class="text text-center text-light">Edit Courses's Data</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="name">Course_Name</label></td>
                    <td><select name="name" id="name">
                        <option value="SW" <?= $courses['name'] =='SW'?'selected':'' ?>>Software</option>
                        <option value="DB" <?= $courses['name'] =='DB'?'selected':'' ?>>Database</option>
                        <option value="LD" <?= $courses['name'] =='LD'?'selected':'' ?>>Logical Design</option>
                        <option value="ML" <?= $courses['name'] =='ML'?'selected':'' ?>>Machine Learning</option>
                        </select>
                    </td>
                </tr>                
                <tr>
                    <td><label for="nm"></label>Age</td>
                    <td> <input type="number" min="1" name="cost" id="nm" value="<?=$courses['cost']?>"></td>
                </tr>
                <tr>
                    <td><label for="hourse">Address</label></td>
                    <td><input type="text" name="hourse" id="hourse" value="<?=$courses['hourse']?>"></td>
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
<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select employees data*/
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM student_courses WHERE id=$id";
    $result = mysqli_query($connect, $query);

    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $student_courses = mysqli_fetch_assoc($result); 
    }
}
/*Edit Data*/
if(isset($_POST["btn"])){   
    $std_id = $_POST["student_id"];      
    if(empty($std_id)){
        $std_id= 'null';
    }
    $crs_id = $_POST["courses_id"];  
    if(empty($crs_id)){
        $crs_id= 'null';
    } 
    $query = "UPDATE student_courses 
    SET
    student_id=$std_id ,            
    courses_id=$crs_id             
    WHERE id=$id";

    $result = mysqli_query($connect, $query);
    if($result){
        header("Location: http://localhost:8080/NTI_Project/Student_Courses/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Edit Student_Courses Data</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="nm"></label>Student_id</td>
                    <td> 
                        <input type="text" name="student_id" id="nm" value="<?=$student_courses['student_id']?>">
                    </td>
                </tr>
                <tr>
                    <td><label for="m_id">courses_id</label></td>                    
                    <td>                    
                        <input type="text" name="courses_id" id="m_id" value="<?=$student_courses['courses_id']?>">                   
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
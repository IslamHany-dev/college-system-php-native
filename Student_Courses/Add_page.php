<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select students*/
$qstd = "SELECT id , name FROM students";
$dresult = mysqli_query($connect, $qstd);
$dcount = mysqli_num_rows($dresult);
if ($dcount > 0) {
   $qstudent = mysqli_fetch_all($dresult,MYSQLI_ASSOC);
}
/*select course*/
$qcrs = "SELECT id , name FROM courses";
$dresult = mysqli_query($connect, $qcrs);
$dcount = mysqli_num_rows($dresult);
if ($dcount > 0) {
   $qcrs = mysqli_fetch_all($dresult,MYSQLI_ASSOC);
}
/*Add Data*/
if(isset($_POST["btn"])){
    $student_id = $_POST["std_id"];   
    $courses_id = $_POST["courses_id"];  
    if($student_id == 'unknown'){
        $student_id = 'null';
    }
    if($courses_id == 'unknown'){
        $courses_id = 'null';
    }
    if(empty($courses_id) || empty($student_id)){
        
    }else{
        $query = "INSERT INTO student_courses(student_id, courses_id) 
        VALUES  ('$student_id',$courses_id)";
    
        $result = mysqli_query($connect, $query);    
        if($result){
            header("Location: http://localhost:8080/NTI_Project/Student_Courses/List_page.php");
            exit;
        }
    }
    
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Add New course_Student Book</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                <td><label for="student_id">Student_Name</label></td>
                    <td><select name="std_id" id="std_id">
                        <option value="unknown">-- Select a Student --</option>
                         <?php foreach($qstudent as $std){?>                            
                        <option value="<?= $std['id']?>"><?= $std['name']?></option>                        
                        <?php }?>
                        </select>
                    </td>
                </tr>
                <tr>
                <td><label for="courses_id">Course_Name</label></td>
                    <td><select name="courses_id" id="courses_id">
                        <option value="unknown">-- Select a Course --</option>
                         <?php foreach($qcrs as $crs){?>                            
                        <option value="<?= $crs['id']?>"><?= $crs['name']?></option>                        
                        <?php }?>
                        </select>
                    </td>
                </tr>
                              
                <tr >
                    <td colspan="2" class="text-center"><button name="btn" class="btn btn-primary w-100">Save</button></td>
                </tr>
            </tbody>
            </table>             
        </form>
        </div>   
                         
    </div>   

</div>

<?php include_once(__DIR__."/../Shared/closePage.php");?>
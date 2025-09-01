<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT sc.id, sc.student_id, sc.courses_id, s.name AS student_name ,c.name AS courses_name FROM student_courses sc JOIN students s
ON sc.student_id = s.id 
JOIN courses c ON sc.courses_id = c.id";
$qresult = mysqli_query($connect, $query);

$student_courses = mysqli_fetch_all($qresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM student_courses where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: http://localhost:8080/NTI_Project/Student_Courses/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    <h1 class="text text-center text-light" style="padding-top: 70px;">student_courses Table</h1>
    <div class="bg-bg-dark card-body">
        
                <table class="table table-striped table-hover table-bordered bg-light ">
                    <tr>
                        <th >
                            Id
                        </th>
                        <th>
                            Student_id
                        </th>
                        <th>
                            Courses_id
                        </th>                       
                    </tr>
                    <?php foreach($student_courses as $scs){?>
                    <tr>
                        <td><?= $scs['id'];?></td>
                        <td><?= $scs['student_name'];?></td>                                    
                        <td><?= $scs['courses_name'];?></td>                                    
                        <td>
                            <a href="/NTI_Project/Student_Courses/Edit_page.php?edit=<?=$scs['id']; ?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                            <a href="/NTI_Project/Student_Courses/List_page.php?delete=<?=$scs['id']; ?>" class="btn btn-danger">Delete</a>   
                            <?php }?>                         
                        </td>                                   

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
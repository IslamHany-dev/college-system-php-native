<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT sd.id, sd.email, sd.phone ,sd.student_id, s.name AS student_name FROM student_details sd JOIN students s 
ON sd.student_id = s.id";
$qresult = mysqli_query($connect, $query);

$student_details = mysqli_fetch_all($qresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM student_details where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: http://localhost:8080/NTI_Project/Student_Details/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    <h1 class="text text-center text-light" style="padding-top: 70px;">student_details Table</h1>
    <div class="bg-bg-dark card-body">
        
                <table class="table table-striped table-hover table-bordered bg-light ">
                    <tr>
                        <th >
                            Id
                        </th>
                        <th>
                            Email
                        </th>
                        <th>
                            Phone
                        </th>
                        <th>
                            Student_id
                        </th>                       
                        <th>Action</th>
                    </tr>
                    <?php foreach($student_details as $sds){?>
                    <tr>
                        <td><?= $sds['id'];?></td>
                        <td><?= $sds['email'];?></td>
                        <td><?= $sds['phone'];?></td>
                        <td><?= $sds['student_name'];?></td>                        
                        <td>
                            <a href="/NTI_Project/Student_Details/Edit_page.php?edit=<?=$sds['id']; ?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                            <a href="/NTI_Project/Student_Details/List_page.php?delete=<?=$sds['id']; ?>" class="btn btn-danger">Delete</a>            
                            <?php }?>                
                        </td>                                   

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
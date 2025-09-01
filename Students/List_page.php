<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT s.id, s.name, s.age, s.address, s.gender, s.doctor_id, d.name AS doctor_name FROM students s LEFT JOIN doctors d 
ON s.doctor_id = d.id";
$qresult = mysqli_query($connect, $query);

$students = mysqli_fetch_all($qresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM students where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: /NTI_Project/Students/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    <h1 class="text text-center text-light" style="padding-top: 70px;">Students Table</h1>
    <div class="bg-bg-dark card-body">
        
                <table class="table table-striped table-hover table-bordered bg-light ">
                    <tr>
                        <th >
                            Id
                        </th>
                        <th >
                            Name
                        </th>
                        <th>
                             Age
                        </th>
                        <th>
                            Address
                        </th>
                        <th>
                            Gender
                        </th>
                        <th>
                            Doctor_Name
                        </th>
                        <th>Action</th>
                    </tr>
                    <?php foreach($students as $std){?>
                    <tr>
                        <td><?= $std['id'];?></td>
                        <td><?= $std['name'];?></td>
                        <td><?= $std['age'];?></td>
                        <td><?= $std['address'];?></td>
                        <td><?= $std['gender'];?></td>
                        <td><?= $std['doctor_name'];?></td>
                        <td>
                            <a href="/NTI_Project/Students/Edit_page.php?edit=<?=$std['id']; ?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                            <a href="/NTI_Project/Students/List_page.php?delete=<?=$std['id']; ?>" class="btn btn-danger">Delete</a>       
                            <?php }?>                     
                        </td>                                   

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
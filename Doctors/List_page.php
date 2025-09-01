<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT * FROM doctors";
$dresult = mysqli_query($connect, $query);

$doctors = mysqli_fetch_all($dresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM doctors where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: http://localhost:8080/NTI_Project/Doctors/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    <h1 class="text text-center text-light" style="padding-top: 70px;">Doctors Table</h1>
    <div class=" bg-bg-dark card-body">
        
                <table class="table table-striped table-hover table-bordered bg-light">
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
                            Salary
                        </th>
                        <th>Action</th>
                    </tr>
                    <?php foreach($doctors as $doc){?>
                    <tr>
                        <td><?= $doc['id'];?></td>
                        <td><?= $doc['name'];?></td>
                        <td><?= $doc['age'];?></td>
                        <td><?= $doc['address'];?></td>
                        <td><?= $doc['gender'];?></td>
                        <td><?= $doc['salary'];?></td>
                        <td>
                            <a href="/NTI_Project/Doctors/Edit_page.php?edit=<?=$doc['id'];?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                            <a href="/NTI_Project/Doctors/List_page.php?delete=<?=$doc['id'];?>" class="btn btn-danger">Delete</a>                            
                            <?php }?>
                        </td>                                   

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>













<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
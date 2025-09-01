<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT * FROM departments";
$qresult = mysqli_query($connect, $query);

$departments = mysqli_fetch_all($qresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM departments where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: http://localhost:8080/NTI_Project/Departments/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    <h1 class="text text-center text-light" style="padding-top: 70px;">Departments Table</h1>
    <div class="bg-bg-dark card-body">
        
                <table class="table table-striped table-hover table-bordered bg-light ">
                    <tr>
                        <th >
                            ID
                        </th>
                        <th>
                            Name
                        </th>                       
                    </tr>
                    <?php foreach($departments as $dpt){?>
                    <tr>
                        <td><?= $dpt['id'];?></td>
                        <td><?= $dpt['name'];?></td>                                    
                        <td>
                            <a href="/NTI_Project/Departments/Edit_page.php?edit=<?=$dpt['id']; ?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                            <a href="/NTI_Project/Departments/List_page.php?delete=<?=$dpt['id']; ?>" class="btn btn-danger">Delete</a>                            
                            <?php }?>
                        </td>                                 

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT e.id, e.name, e.manager_id, m.name AS manager_name FROM employees e LEFT JOIN employees m 
ON e.manager_id = m.id";
$qresult = mysqli_query($connect, $query);
$employees = mysqli_fetch_all($qresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM employees where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: http://localhost:8080/NTI_Project/Employees/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    
    <h1 class="text text-center text-light" style="padding-top: 70px;">Employees Table</h1>
    <div class="bg-bg-dark card-body">
        
                <table class="table table-striped table-hover table-bordered bg-light ">
                    <tr>
                        <th >
                            ID
                        </th>
                        <th>
                            Name
                        </th>
                        <th>
                            Manager_Name
                        </th>                       
                    </tr>
                    <?php foreach($employees as $emp){?>
                    <tr>
                        <td><?= $emp['id'];?></td>
                        <td><?= $emp['name'];?></td>                                    
                        <td><?= $emp['manager_name'];?></td>                                    
                        <td>
                            <a href="/NTI_Project/Employees/Edit_page.php?edit=<?=$emp['id']; ?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                            <a href="/NTI_Project/Employees/List_page.php?delete=<?=$emp['id']; ?>" class="btn btn-danger">Delete</a>                            
                            <?php }?>
                        </td>                                  

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
<?php
include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
$query = "SELECT * FROM courses";
$qresult = mysqli_query($connect, $query);

$courses = mysqli_fetch_all($qresult, MYSQLI_ASSOC);

/*delete data*/
if(isset($_GET["delete"])){
$id = $_GET["delete"];
$query = "DELETE FROM courses where id = $id";
$result = mysqli_query($connect, $query);
if($result){
    header("Location: http://localhost:8080/NTI_Project/Courses/List_page.php");
    exit;
}
}
?>
<?php auth();?> 
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php");?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php");?>


<div class="container-fluid align-content-center">
    
    <h1 class="text text-center text-light" style="padding-top: 70px;">Courses Table</h1>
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
                            Cost
                        </th>
                        <th>
                            Hours
                        </th>                       
                        <th>Action</th>
                    </tr>
                    <?php foreach($courses as $crs){?>
                    <tr>
                        <td><?= $crs['id'];?></td>
                        <td><?= $crs['name'];?></td>
                        <td><?= $crs['cost'];?></td>
                        <td><?= $crs['hourse'];?></td>                        
                        <td>
                            <a href="/NTI_Project/Courses/Edit_page.php?edit=<?=$crs['id']; ?>" class="btn btn-primary">Edit</a>
                            <?php if($_SESSION['role'] == 'admin'){?>
                                <a href="/NTI_Project/Courses/List_page.php?delete=<?=$crs['id']; ?>" class="btn btn-danger">Delete</a>                            
                            <?php }?>
                        </td>                                   

                    </tr>     
                    <?php }?>           
                </table>            
    </div>   

</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php");?>
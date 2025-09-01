<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select employees data*/
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM employees WHERE id=$id";
    $result = mysqli_query($connect, $query);

    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $employees = mysqli_fetch_assoc($result); 
    }
}
/*select doctor*/
$qmanager = "SELECT id , name FROM employees";
$dresult = mysqli_query($connect, $qmanager);
$dcount = mysqli_num_rows($dresult);
if ($dcount > 0) {
   $qmanager = mysqli_fetch_all($dresult,MYSQLI_ASSOC);
}
/*Edit Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];
    $manager_id = $_POST["manager_id"];   
    if($manager_id == 'unknown'){
        $manager_id= 'null';
    }
    $query = "UPDATE employees 
    SET name='$name',
    manager_id=$manager_id             
    WHERE id=$id";

    $result = mysqli_query($connect, $query);
    if($result){
        header("Location: http://localhost:8080/NTI_Project/Employees/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Edit Employee's Data</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="nm"></label>Name</td>
                    <td> 
                        <input type="text" name="name" id="nm" value="<?=$employees['name']?>">
                    </td>
                </tr>
                <tr>
                <td><label for="manager_id">Manager_Name</label></td>
                    <td><select name="manager_id" id="manager_id">
                        <option value="unknown" <?= empty($employees['manager_id']) ? 'selected' : '' ?>>-- Select a Manager --</option>
                         <?php foreach($qmanager as $mng){?>                            
                        <option value="<?= $mng['id']?>" <?= $employees['manager_id'] == $mng['id'] ? 'selected' : '' ?>><?= $mng['name']?></option>                        
                        <?php }?>
                        </select>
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
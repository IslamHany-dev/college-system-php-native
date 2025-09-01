<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select employee*/
$qmngr = "SELECT id , name FROM employees";
$dresult = mysqli_query($connect, $qmngr);
$dcount = mysqli_num_rows($dresult);
if ($dcount > 0) {
   $qmanager = mysqli_fetch_all($dresult,MYSQLI_ASSOC);
}
/*Add Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];   
    $manager_id = $_POST["manager_id"];   
    if($manager_id == 'unknown'){
        $manager_id = 'null';
    }
    $query = "INSERT INTO employees(name, manager_id) 
    VALUES ('$name',$manager_id)";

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
    <h1 class="text text-center text-light">Add New Employee</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="name" class="text-start pe-3">Employee<br> Name</label></td>
                    <td><input type="text" name="name" id="name" value=""></td>
                </tr>
                <tr>
                <td><label for="manager_id">Manager_Name</label></td>
                    <td><select name="manager_id" id="manager_id">
                        <option value="unknown">-- Select a Manager --</option>
                         <?php foreach($qmanager as $mng){?>                            
                        <option value="<?= $mng['id']?>"><?= $mng['name']?></option>                        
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
<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select doctor*/
$qDctr = "SELECT id , name FROM doctors";
$dresult = mysqli_query($connect, $qDctr);
$dcount = mysqli_num_rows($dresult);
if ($dcount > 0) {
   $qDoctor = mysqli_fetch_all($dresult,MYSQLI_ASSOC);
}
/*Add Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $address = $_POST["address"];
    $gender = $_POST["gender"];
    $doctor_id = $_POST["doctor_id"];
    if($doctor_id == 'unknown'){
        $doctor_id = 'null';
    }
    $query = "INSERT INTO students(id,name,age,address,gender,doctor_id) 
    VALUES  (null,'$name',$age,'$address','$gender',$doctor_id)";

    $result = mysqli_query($connect, $query);    
    if($result){
        header("Location: http://localhost:8080/NTI_Project/Students/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Add New Students</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td><label for="name">Name</label></td>
                    <td><input type="text" name="name" id="name" value=""></td>
                </tr>
                <tr>
                    <td><label for="age"></label>Age</td>
                    <td> <input type="number" min="1" name="age" id="age" value=""></td>
                </tr>
                <tr>
                    <td><label for="address">Address</label></td>
                <td><input type="text" name="address" id="address" value=""></td>
                </tr>
                <tr>
                    <td><label for="gen">Gender</label></td>
                    <td><select name="gender" id="gen" class="w-100">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        </select>
                    </td>
                </tr>
                <tr>
                <td><label for="doctor_id">Doctor_Name</label></td>
                    <td><select name="doctor_id" id="doctor_id" class="w-100">
                        <option value="unknown">-- Select a Doctor --</option>
                         <?php foreach($qDoctor as $doc){?>                            
                        <option value="<?= $doc['id']?>"><?= $doc['name']?></option>                        
                        <?php }?>
                        </select>
                    </td>
                </tr>
                <tr ><td colspan="2" class="text-center"><button name="btn" class="btn btn-primary w-100">Save</button></td></tr>
            </tbody>
            </table>             
        </form>
        </div>   
                         
    </div>   

</div>









<?php include_once(__DIR__."/../Shared/closePage.php");?>
<?php
include(__DIR__."/../DataBase/db.php");
include("../Shared/functions.php");
/*select data*/
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM students WHERE id=$id";
    $result = mysqli_query($connect, $query);

    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $student = mysqli_fetch_assoc($result); 
    }
}
/*select doctor*/
 $qdoctor = "SELECT id , name FROM doctors";
 $dresult = mysqli_query($connect, $qdoctor);
 $dcount = mysqli_num_rows($dresult);
 if ($dcount > 0) {
    $doctors = mysqli_fetch_all($dresult,MYSQLI_ASSOC);
 }
/*Edit Data*/
if(isset($_POST["btn"])){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $address = $_POST["address"];
    $gender = $_POST["gender"];
    $docid = $_POST["doctor_id"];
    if($docid == 'unknown'){
        $docid = 'null';
    }
    $query = "UPDATE students 
    SET name='$name',
        age=$age,
        address='$address',
        gender='$gender',
        doctor_id=$docid
    WHERE id=$id";

    $result = mysqli_query($connect, $query);
    if($result){
        header("Location: /NTI_Project/Students/List_page.php");
        exit;
    }
}
?>
<?php auth();?> 
<?php include_once(__DIR__."/../Shared/openPage.php");?>
<?php include_once(__DIR__."/../Shared/navbar.php");?>


<div class="container-fluid align-content-center vh-100">
    <h1 class="text text-center text-light">Edit student's Data</h1>
    <div class="bg-dark card-body d-flex justify-content-center h-75">
        <div class="w-75 bg-success d-flex justify-content-center">
        <form action="" method="POST" class="bg-dark w-100 d-flex justify-content-center">
        <table >
            <tbody class="text-light w-100">
                <tr>
                    <td> <label for="name">Name</label></td>
                    <td><input type="text" name="name" id="name" value="<?=$student['name']?>"></td>
                </tr>
                <tr>
                    <td><label for="age"></label>Age</td>
                    <td> <input type="number" min="1" name="age" id="age" value="<?=$student['age']?>"></td>
                </tr>
                <tr>
                    <td><label for="address">Address</label></td>
                    <td><input type="text" name="address" id="address" value="<?=$student['address']?>"></td>
                </tr>
                <tr>
                    <td><label for="gen">Gender</label></td>
                    <td><select name="gender" id="gen">
                        <option value="male" <?= $student['gender'] =='male'?'selected':'' ?>>Male</option>
                        <option value="female" <?= $student['gender'] =='female'?'selected':'' ?>>Female</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="doctorid">Doctor_Name</label></td>
                    <td><select name="doctor_id" id="doctor_id">
                    <option value="unknown" <?= empty($student['doctor_id']) ? 'selected' : '' ?>>-- Select a doctor --</option>
                         <?php foreach($doctors as $doc){?>                            
                        <option value="<?= $doc['id']?>" <?= $student['doctor_id'] == $doc['id'] ? 'selected' : '' ?>><?= $doc['name']?></option>                        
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
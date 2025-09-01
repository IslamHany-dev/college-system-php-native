<?php
function auth(){
    if(!(isset($_SESSION['username']) && ($_SESSION['role'] == "admin" || $_SESSION['role'] == "subadmin"))){
        header("Location: /NTI_Project/Auth/login.php");
             exit; 
    }
}

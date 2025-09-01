
<div class="bg-light">
<nav class="navbar navbar-expand-lg bg-body-tertiary navbar-light bg-light fixed-top "
       style="background: linear-gradient(to right, #ffcc00, #ff8800);!important">
  <div class="container-fluid">
    <a class="navbar-brand" href="/NTI_Project/index.php"><b>Navbar</b></a>    
       
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
       
        <li class="nav-item dropdown fw-bold">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Doctors
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Doctors/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Doctors/List_page.php">List</a></li>
            
          </ul>
        </li>
        <li class="nav-item dropdown fw-bold">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Students
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Students/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Students/List_page.php">List</a></li>
            
          </ul>
        </li>
        <li class="nav-item dropdown fw-bold">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Courses
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Courses/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Courses/List_page.php">List</a></li>
            
          </ul>
        </li>
        <li class="nav-item dropdown fw-bold">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Departments
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Departments/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Departments/List_page.php">List</a></li>
            
          </ul>
        </li>
        <li class="nav-item dropdown fw-bold">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Employee
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Employees/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Employees/List_page.php">List</a></li>            
          </ul>
        </li> 

        <li class="nav-item dropdown fw-bold">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Student_Courses
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Student_Courses/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Student_Courses/List_page.php">List</a></li>
          </ul>  
          <li class="nav-item dropdown fw-bold ">
          <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Student_Details
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/NTI_Project/Student_Details/Add_page.php">Add</a></li>
            <li><a class="dropdown-item" href="/NTI_Project/Student_Details/List_page.php">List</a></li>
            
          </ul> 
      </ul>
    </div>
    <div class="d-flex justify-content-end">
      <?php if(!(isset($_SESSION['username']))){?>
           <a class="btn btn-primary mx-1" href="/NTI_Project/Auth/login.php">login</a>
        <?php }else{?>
            <form action="/NTI_Project/Auth/logout.php" method="POST">
            <button name="logout" class="btn btn-danger" >Logout</button>
            </form>
        <?php }?>
                
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">      
          <span class="navbar-toggler-icon"></span>
        </button> 
    </div>   
  </div>
</nav>
</div>
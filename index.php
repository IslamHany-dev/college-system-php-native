<?php include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/DataBase/db.php"); ?> 

<?php include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/openPage.php"); ?>
<?php include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/navbar.php"); ?>

<section class="sec1 d-flex flex-column vh-100 text-center text-light" 
            style="background-image: url('Images/A-Black-Background-Website.jpg'); 
                   background-size: cover; background-position: center;"> 
     
        <div class="d-flex flex-column justify-content-center align-items-center flex-grow-1">

             <h1 class="fw-bold text-warning w-75">My First Native PHP Project 🚀</h1>
            <p class="w-75 fs-5">
                This is my first website built completely with <strong>PHP Native</strong>.  
                It’s a simple yet powerful <strong>Dashboard System</strong> that manages 
                <strong>students</strong> and <strong>doctors</strong> with easy access 
                to their data, providing CRUD operations and a clean interface.
            </p>
            <div class="row w-100 text-black justify-content-center pt-4 g-4">
                <div class="col-12 col-md-6 col-lg-3">
                <a href="/NTI_Project/Doctors/List_page.php" class="text-decoration-none">
                    <div class="card p-4 text-center shadow-lg h-100"
                        style="background: linear-gradient(to right, #36d1dc, #5b86e5); color:white; cursor:pointer;">
                        <h5 class="fw-bold">Doctors</h5>
                        <p class="mb-0">Manage doctor data</p>
                    </div>
                </a>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <a href="/NTI_Project/Students/List_page.php" class="text-decoration-none">
                        <div class="card p-4 text-center shadow-lg h-100"
                            style="background: linear-gradient(to right, #11998e, #38ef7d);color:white; cursor:pointer;">
                            <h5 class="fw-bold">Students</h5>
                            <p class="mb-0">Manage student data</p>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <a href="/NTI_Project/Courses/List_page.php" class="text-decoration-none">
                        <div class="card p-4 text-center shadow-lg h-100"
                            style="background: linear-gradient(to right, #ff758c, #ff7eb3);color:white; cursor:pointer;">
                            <h5 class="fw-bold">Courses</h5>
                            <p class="mb-0">Manage courses info</p>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <a href="/NTI_Project/Employees/List_page.php" class="text-decoration-none">
                        <div class="card p-4 text-center shadow-lg h-100"
                            style="background: linear-gradient(to right, #ffcc00, #ff8800);color:white; cursor:pointer;">
                            <h5 class="fw-bold">Employees</h5>
                            <p class="mb-0">Manage employees</p>
                        </div>
                    </a>
                </div>
            </div>
            
        </div>
    </section>

<footer class="bg-black text-light py-2 text-center edit_foot pb-0" style="margin-top:auto;">
        <p class="mb-0 text-warning">© 2025 My Company. All rights reserved.
            <a href="#" class="text-light ms-2">Terms And Condition</a>
            <a href="#" class="text-light">Privacy Policy</a>
        </p>
  </footer>
<?php include($_SERVER['DOCUMENT_ROOT'] . "/NTI_Project/Shared/closePage.php"); ?>
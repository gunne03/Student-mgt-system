<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

include 'db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google fonts -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>
    <div class="container-fluid p-4 bg-light min-vh-100">
        <?php if(isset($_GET['success'])){ ?>

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle-fill"></i>

                Student Added Successfully

                <button class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        <?php } ?>
        <!-- Top Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold">Students List</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="index.php" class="text-decoration-none">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                        Students
                        </li>
                    </ol>
                </nav>
            </div>
            <a href="add_student.php" class="btn btn-purple px-4 py-2"><i class="bi bi-plus-lg me-2">Add Students</i></a>
        </div>
        <!-- Main Card -->
         <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <!-- Top Controls -->
                 <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                    <h5 class="fw-semibold">
                        Student Information
                    </h5>
                    <div class="d-flex flex-column flex-md-row gap-3 w-100">
                        <form method="get" class="d-flex w-100">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" id="searchInput" name="search" class="form-control" placeholder="Search Student">
                                
                            </div>
                        </form>
                        <select class="form-select">
                            <option>Last 30 days</option>
                            <option>Last 7 days</option>
                        </select>
                    </div>
                 </div>
                 <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr class="student-row">
                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Address</th>
                                <th>Class</th>
                                <th>Date of Birth</th>
                                <th>Phone</th>
                                <th class="align-items-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(isset($_GET['search'])){
                                $search = $_GET['search'];
                                $query = "Select * from students where name like '%$search%' or roll_no like '%$search%'";
                            }else{
                                $query = "Select * from students";
                            }
                            $result = mysqli_query($conn,$query);
                            while($row = mysqli_fetch_assoc($result)){
                                ?>
                                    <tr class="student-row">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="uploads/<?php echo $row['image']; ?>" class="student-img">
                                                <?php echo $row['name']; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo $row['roll_no']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['address']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['class']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['dob']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['phone']; ?>
                                        </td>
                                        <td>
                                            <a href="edit_student.php?id=<?php echo $row['id']; ?>"
                                            class="action-btn edit-btn">

                                            <i class="bi bi-pencil"></i>

                                            </a>

                                            <a href="delete_student.php?id=<?php echo $row['id']; ?>"
                                            class="action-btn delete-btn" onclick="return confirmDelete()">

                                            <i class="bi bi-trash"></i>

                                            </a>
                                        </td>
                                    </tr>
                                <?php 
                                }
                                ?>
                        </tbody>
                    </table>
                 </div>
            </div>
         </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js?v=2"></script>
</body>
</html>
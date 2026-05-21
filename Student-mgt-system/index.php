<?php 
    include 'db.php';
    session_start();
    if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    }
    $total_students_query = "Select * from students";
    $total_students_result = mysqli_query($conn, $total_students_query);
    $total_students = mysqli_num_rows($total_students_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google fonts -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            Student Management System
        </a>

        <!-- Mobile Toggle Button -->

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Navbar Links -->

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="add_student.php">
                        Add Student
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="view_students.php">
                        View Students
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                    <a href="logout.php"
                       class="btn btn-danger">

                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>
<div class="container-fluid p-4">

    <!-- Heading -->

    <h2 class="fw-bold mb-4">
        Admin Dashboard
    </h2>

    <!-- Cards -->

    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card border-0 shadow-sm p-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">
                            Students
                        </p>

                        <h3 class="counter">
                            <?php echo $total_students; ?>
                        </h3>

                    </div>

                    <i class="bi bi-mortarboard-fill fs-1 text-primary"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card border-0 shadow-sm p-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">
                            Courses
                        </p>

                        <h3 class="counter">8</h3>

                    </div>

                    <i class="bi bi-book-fill fs-1 text-success"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card border-0 shadow-sm p-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">
                            Teachers
                        </p>

                        <h3 class="counter">12</h3>

                    </div>

                    <i class="bi bi-person-workspace fs-1 text-warning"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card border-0 shadow-sm p-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">
                            Admins
                        </p>

                        <h3 class="counter">2</h3>

                    </div>

                    <i class="bi bi-person-fill-gear fs-1 text-danger"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Chart + Table -->

    <div class="row">

        <!-- Chart -->

        <div class="col-md-5 mb-4">

            <div class="card border-0 shadow-sm p-4">

                <h5 class="mb-4">
                    Students Overview
                </h5>

                <canvas id="studentChart"></canvas>

            </div>

        </div>

        <!-- Recent Students -->

        <div class="col-md-7 mb-4">

            <div class="card border-0 shadow-sm p-4">

                <div class="d-flex justify-content-between mb-3">

                    <h5>
                        Recent Students
                    </h5>

                    <a href="view_students.php"
                       class="btn btn-sm btn-primary">

                        View All

                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>

                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                <th>Phone</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $student_query = "SELECT * FROM students ORDER BY id DESC LIMIT 5";

                        $student_result = mysqli_query($conn, $student_query);

                        while($row = mysqli_fetch_assoc($student_result)){

                        ?>

                            <tr>

                                <td>
                                    <?php echo $row['name']; ?>
                                </td>

                                <td>
                                    <?php echo $row['roll_no']; ?>
                                </td>

                                <td>
                                    <?php echo $row['class']; ?>
                                </td>

                                <td>
                                    <?php echo $row['phone']; ?>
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

</div>

<!-- Chart JS -->

<script>

const ctx = document.getElementById('studentChart');

new Chart(ctx, {

    type: 'doughnut',

    data: {
        labels: ['Students', 'Courses', 'Teachers'],
        datasets: [{
            data: [<?php echo $total_students; ?>, 8, 12],
            backgroundColor:[
                '#7c3aed',
                '#a855f7',
                '#c084fc'
            ],
            borderWidth:0
        }]
    },

    options:{
        cutout:'75%',
        plugins:{
            legend:{
                position:'bottom'
            }
        }
    }

});

</script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="js/script.js?v=2"></script>
</body>
</html>
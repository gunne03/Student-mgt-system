<?php 
include 'db.php';
session_start();
    if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    }
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $class = $_POST['class'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, "uploads/".$image);

    $query = "Insert into students(name, roll_no, class, dob, phone, address, image) values('$name', '$roll_no', '$class', '$dob', '$phone', '$address', '$image')";
    $result = mysqli_query($conn, $query);
    
    if($result){

    header("Location: view_students.php?success=1");

    exit();

    }else{

        echo "Failed to add student";

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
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
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4">
            <h2 class="mb-4">
                Add Student
            </h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label"> Student Name </label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label"> Roll Number </label>
                        <input type="text" name="roll_no" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label"> Class </label>
                        <input type="text" name="class" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Student Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Address </label>
                        <textarea name="address" class="form-control" required></textarea>
                    </div>

                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Student Image</label>
                    <input type="file" name="image" class="form-control" required>
                    <img src="" id="previewImg" class="rounded-circle mt-3" style="display:none; object-fit:cover;" height="90", width="90">
                </div>
                <button class="btn btn-primary" type="submit" name="add_student">Add Student</button>
            </form>
        </div>

    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="js/script.js?v=2"></script>
</body>
</html>
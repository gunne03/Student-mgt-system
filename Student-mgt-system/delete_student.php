<?php 
include 'db.php';
$id = $_GET['id'];
$query = "Delete from students where id = $id";
$result = mysqli_query($conn, $query);
if($result){
    header("Location: view_students.php");
}
else{
    echo "Delete Failed";
}
?>
<?php

session_start();
if (!isset($_SESSION['user'])) {
    header("location:login.php");
    exit();
}
if(isset($_POST['add_students'])){
   include 'dbconn.php';
   $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $age = $_POST['age'];
    
   if(empty($first_name) || empty($last_name) || empty($age)){
        echo "<script>alert('All fields are required.'); window.location.href='index.php';</script>";
    } else {
        $query = "INSERT INTO student (first_name, last_name, age) VALUES ('$first_name', '$last_name', '$age')";
        $result = mysqli_query($conn, $query);
        if($result){
            echo "<script>alert('Student added successfully.'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Failed to add student: " . mysqli_error($conn) . "'); window.location.href='index.php';</script>";
        }
    }

}

?>
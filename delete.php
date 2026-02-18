<?php 
session_start();
if (!isset($_SESSION['user'])) {
    header("location:login.php");
    exit();}
@include 'header.php';
@include 'dbconn.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

$query = "DELETE FROM student WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
} else {
    header("location:index.php?delete_msg=Success");
    exit();
}
} 
?>
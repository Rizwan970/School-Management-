<?php
session_start();
//error_reporting(0);
$servername="localhost";
$username="root";
$password="";
$database="smsdb";

$conn= new mysqli($servername, $username, $password, $database);
$id= $_GET['id'];

$query="DELETE FROM addstudent WHERE id='$id' ";
$data=mysqli_query($conn,$query);

if($data)
{
 echo '<script>alert("Record Deleted.")</script>';
echo "<script>window.location.href ='manage_student.php'</script>";
}
?>
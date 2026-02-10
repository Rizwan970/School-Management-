<?php
session_start();
error_reporting(0);
$servername="localhost";
$username="root";
$password="";
$database="smsdb";

$conn= new mysqli($servername, $username, $password, $database)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Login</title>
 <link rel="stylesheet" href="login.css">
<style>
html {
       height: 100%;
}

body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;   
    }

   .login-box {
position: absolute;
top: 50%;
left: 50%;
width: 400px;
padding: 40px;
transform: translate(-50%, -50%);
background: rgba(0, 0, 0, 0.5);
box-sizing: border-box;
box-shadow: 0 15px 25px rgba(0, 0, 0, 0.6);
border-radius: 10px;
}

.login-box h2 {
margin: 0 0 30px;
padding: 0;
color: #fff;
text-align: center;
}

.login-box .user-box {
position: relative;
}

.login-box  .user-box input {
width: 100%;
padding: 10px 0;
font-size: 16px;
color: #fff;
margin-bottom: 30px;
border: none;
border-bottom: 1px solid #fff;

background: transparent;
}

.login-box .user-box label {
position: absolute;
top: 0;
left: 0;
padding: 10px 0;
font-size: 16px;
color: #fff;
pointer-events: none;
transition: 0.5s;
}

.login-box .user-box input:focus ~ label,
.login-box .user-box input:valid ~ label {
top: -20px;
left: 0;
color: #03e9f4;
font-size: 12px;
}

.login-box form a {
position: relative;
display: inline-block;
padding: 10px 20px;
color: #03e9f4;
font-size: 16px;
text-decoration: none;
text-transform: uppercase;
overflow: hidden;
transition: 0.5s;
margin-top: 40px;
letter-spacing: 4px;
}

.login-box a:hover {
background: #03e9f4;
color: #fff;
border-radius: 5px;
box-shadow: 0 0 5px #03e9f4, 0 0 25px #03e9f4, 
0 0 50px #03e9f4, 0 0 100px #03e9f4;
}

.login {
 background-color:  #03e9f4;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
}

}
</style>
</head>
<body>
<a href="login.php"><img src="images/premium_photo-1661456342021-faa4a2ac84f1.jpeg" height="800" width="1500"></a>
    <div class="login-box">
            <h2>School Management System</h2>
         <form method="POST">
<div class="user-box">
<input type="text" name="username">
<label for="">Username</label>
            </div>
<div class="user-box">
<input type="Password" name="password">
                <label for="">Password</label>
            </div>
<input type="submit" name="login" value="LOGIN" class="login">
   </div>
</form>
</body>
</html>

<?php 
if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];

$query="SELECT*FROM login WHERE username='$username' && password='$password' ";
$data=mysqli_query($conn, $query);
$total=mysqli_num_rows($data);
//echo $total;
if($total==1)
{
 echo '<script>alert("Login Succesful.")</script>';
echo "<script>window.location.href ='admin.php'</script>";
}
else
{
 echo '<script>alert("Invalid Details.")</script>';
}
}

?>


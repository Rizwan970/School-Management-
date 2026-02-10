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
    <title>User Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #3498db;
        }

        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .input-group {
            margin-bottom: 1.2rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }

        .input-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .input-group input:focus {
            outline: none;
            border-color: #3498db;
        }

        .login {
            width: 100%;
            padding: 0.8rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }

        .login:hover {
            background: #2980b9;
        }

        .register-link {
            text-align: center;
            margin-top: 1rem;
        }

        .register-link a {
            color: #3498db;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
        <h2>User Login</h2>
        <form method="POST">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
          <input type="submit" name="login" value="LOGIN" class="login">
           

            </div>
        </form>
    </div>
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
echo "<script>window.location.href ='user1.html'</script>";
}
else
{
 echo '<script>alert("Invalid Details.")</script>';
}
}

?>


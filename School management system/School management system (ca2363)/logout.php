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
    <title>Logout</title>
 <link rel="stylesheet" href="logout.css">
</head>
<body>
<a href="logout.php"><img src="images/colorful-stationery-supplies-on-a-light-blue-desk-free-photo.jpeg" height="700" width="1400"></a>
    <div class="logout-container">
        <div class="logout-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
  </svg>
        </div>
        
        <h1 class="logout-title">Logout Confirmation</h1>
        <p class="logout-message">Are you sure you want to log out of your account?</p>

        <div class="user-info">
            <div class="user-name">Rizwan Sayyed</div>
            <div class="user-email">rizwan123@gmail.com</div>
        </div>

        <div class="button-group">
<a href="Home.html">
            <button class="btn btn-primary">Logout</button></a>
<?php
session_unset()
?>
   </div>

        <p class="footer-text">
            Having trouble? <a href="#">Contact Support</a>
        </p>
    </div>
</body>
</html>
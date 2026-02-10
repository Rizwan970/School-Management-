<?php 
$servername="localhost";
$username="root";
$password="";
$database="smsdb";

$conn= new mysqli($servername, $username, $password, $database);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard -SMS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --text-color: #333;
            --sidebar-width: 250px;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
        }

        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--primary-color);
            height: 100vh;
            position: fixed;
            padding: 1rem;
            color: white;
        }

   .student-profile {
            text-align: center;
            padding: 1.5rem;
            border-bottom: 1px solid #34495e;
        }

        .student-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 1rem;
            object-fit: cover;
        }

        .student-name {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-menu li {
            margin-bottom: 0.5rem;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 0.75rem 1rem;
            display: block;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .nav-menu a:hover {
            background-color: #34495e;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            width: calc(100% - var(--sidebar-width));
        }
.dropdown {
  position: relative;
  display: inline-block;
cursor: pointer;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: var(--primary-color);
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  padding: 12px 16px;
  z-index: 1;
}

.dropdown:hover .dropdown-content {
  display: block;
cursor: pointer;
}
         .welcome-banner {
            background-color: var(--primary-color);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .stat-card h3 {
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .stat-card .number {
            font-size: 1.8rem;
            color: Black;
            font-weight: bold;
        }

        .recent-activity {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }

        .chart-container {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quick-actions {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .action-button {
            padding: 1rem;
            border: none;
            border-radius: 4px;
            background-color: var(--secondary-color);
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .action-button:hover {
            background-color: #2980b9;
        }

        .notification {
            background-color: var(--accent-color);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 50%;
            font-size: 0.8rem;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
                overflow: hidden;
            }

            .main-content {
                margin-left: 60px;
                width: calc(100% - 60px);
            }

            .logo {
                font-size: 1.2rem;
                padding: 0.5rem;
            }

            .nav-menu span {
                display: none;
            }

          
        }
    </style>
</head>
<body>
    <aside class="sidebar sidebar-ofcanvas" id="sidebar"">
   <div class="student-profile">
            <img src="images/images.jpeg" alt="" class="student-avatar">
            <div class="student-name">Admin</div>
</div>
            <ul class="nav-menu">
           <li><a href="admin.php"><span>Dashboard</span></a></li>
           <div class="dropdown">
<li><a href=""><span>> Students</span></a></li>
  <div class="dropdown-content">
  <li><a href="add_student.php">Add Student</a></li>
   <li><a href="manage_student.php">Manage Student</a></li>
  </div>
</div>  <br>
  
  <div class="dropdown">
<li><a href="#"><span>> Teacher</span></a></li>
  <div class="dropdown-content">
  <li><a href="add_teacher.php">Add Teacher</a></li>
   <li><a href="manage_teacher.php">Manage Teacher</a></li>
  </div>
</div> <br>

<div class="dropdown">
<li><a href="#"><span>> Class</span></a></li>
  <div class="dropdown-content">
  <li><a href="add_class.php">Add Class</a></li>
   <li><a href="manage_class.php">Manage Class</a></li>
  </div>
</div>                         
            <li><a href="#"><span>Settings</span></a></li>
              <li><a href="logout.php"><span>Logout</span></a></li>
        </ul>
    </aside>

      <main class="main-content">
        <div class="welcome-banner">
            <h1>Welcome Admin...!</h1>
            <p>....</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Students<br>
<?php 
error_reporting(0);
$query="SELECT*FROM addstudent";
$data=mysqli_query($conn, $query);
$total=mysqli_num_rows($data);
if($data!=0)
{
echo "$total";
}
else
{
echo "No records found";
}
?>
            </div>

            <div class="stat-card">
                <h3>Total Teachers<br>
<?php 
error_reporting(0);
$query="SELECT*FROM addteacher";
$data=mysqli_query($conn, $query);
$total=mysqli_num_rows($data);
if($data!=0)
{
 echo "$total";
}
else
{
echo "No records found";
}
?></h3>
            </div>
            <div class="stat-card">
                <h3>Total Classes<br>
<?php 
error_reporting(0);
$query="SELECT*FROM addclass";
$data=mysqli_query($conn, $query);
$total=mysqli_num_rows($data);
if($data!=0)
{
echo "$total";
}
else
{
echo "No records found";
}
?></h3>
            </div>
            <div class="stat-card">
                <h3>Average Attendance</h3>
                <div class="number">92%</div>
            </div>
        </div>

 </div>
        </div>
    </main>
</body>
</html>
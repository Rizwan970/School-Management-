<?php
session_start();
//error_reporting(0);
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

    <title>Manage Teacher</title>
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
    .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        } 
  .action-buttons {
            display: flex;
            justify-content: flex-end;
            margin: 0 20px 20px;
            gap: 10px;
        }
        
     .update {
            background-color:  var(--primary-color);
            color: white;
            padding: 9px 11px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        
.delete {
            background-color: #e74c3c;
            color: white;
            padding: 8px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
 
     
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f9f9f9;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .action-cell {
            display: flex;
            gap: 5px;
        }
        
      
        
        .page-item {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .page-item.active {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background-color: #d5f5e3;
            color: #2ecc71;
        }
        
        .status-inactive {
            background-color: #fadbd8;
            color: #e74c3c;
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
        }
    </style>
<aside class="sidebar sidebar-ofcanvas" id="sidebar"">
   <div class="student-profile">
            <img src="images/images.jpeg" alt="" class="student-avatar">
            <div class="student-name">Admin</div>
</div>
            <ul class="nav-menu">
           <li><a href="admin.php"><span>Dashboard</span></a></li>           
            
 <div class="dropdown"> 
<li><a href="#"><span>> Teacher</span></a></li>
  <div class="dropdown-content">
  <li><a href="add_teacher.php"> Add Teacher</a></li>
   <li><a href="manage_teacher.php">Manage Teacher</a></li>
  </div>
</div> 
            
           
              <li><a href="logout.php"><span>Logout</span></a></li>
        </ul>
    </aside>

     <main class="main-content">
        <div class="welcome-banner">
            <h1>Welcome Admin...!</h1>
            <p>....</p>
        </div>
    <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                         <th>Phone</th>
                         <th>Subject</th>
                         <th>Joining Date</th>
                       <th>Action</th>
                    </tr>
                </thead>
                <tbody>
<?php
$servername="localhost";
$username="root";
$password="";
$database="smsdb";

$conn= new mysqli($servername, $username, $password, $database);

if($conn->connect_error)
{
die("Connection failed:".$conn->connect_error);
}

$sql="SELECT*FROM addteacher";
$result=$conn->query($sql);

if(!$result)
{
die("invalid query:".$conn->error);
}

while($row=$result->fetch_assoc())
{
echo"   <tr>
                        <td>$row[id]</td>
                        <td>$row[fname]</td>
                        <td>$row[lname]</td>    
                        <td>$row[email]</td> 
                         <td>$row[phone]</td>
                          <td>$row[subject]</td>
                        <td>$row[joining_date]</td>        
                        <td><a href='edit_teacher.php?id=$row[id]'><input type='submit' value='Update' class='update'></a>
                      <a href='delteacher.php?id=$row[id]'<input type='submit' value='Delete' class='delete'>Delete</a></td>
                          
                   </td>
                    </tr>                  
";
}
?>
                </tbody>
            </table>
        </div>
        
</body>
</html>
<?php 
$servername="localhost";
$username="root";
$password="";
$database="smsdb";

$conn= new mysqli($servername, $username, $password, $database);
$id=$_GET['id'];
$sql="SELECT*FROM addstudent where id='$id' ";
$result=$conn->query($sql);
$row=$result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Student  Management System|| Update Student Details</title>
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
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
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
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-title {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1;
            min-width: 250px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group textarea {
            height: 100px;
            resize: vertical;
        }

        .form-group select {
            background-color: white;
        }

        .required::after {
            content: " *";
            color: #e74c3c;
        }

        .form-buttons {
            text-align: center;
            margin-top: 30px;
        }

        .submit-btn {
            background-color: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }

        .reset-btn {
            background-color: #95a5a6;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 10px;
            transition: background-color 0.3s;
        }

        .reset-btn:hover {
            background-color: #7f8c8d;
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
<li><a href="#"><span>> Students</span></a></li>
  <div class="dropdown-content">
  <li><a href="add_student.php">Add Student</a></li>
   <li><a href="manage_student.php">Manage Student</a></li>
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
          <div class="container">
        <div class="form-header">
            <h1>Update Student Details</h1>
                   </div>

        <form method="POST">
            <!-- Basic Information Section -->
            <div class="form-section">
                <h2 class="section-title">Student Details</h2>
                 <div class="form-row">     
                    <div class="form-group">
                        <label class="required">Student Name</label>
                        <input type="text" name="sname" value="<?php echo $row['sname']; ?>" required>
                    </div>    
                       <div class="form-group">
                        <label class="required">Date of Birth</label>
                        <input type="date" name="dob" value="<?php echo $row['dob']; ?>" required>
                    </div>
</div>
                   <div class="form-row">
                    <div class="form-group">
                        <label class="required">Gender</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male"
<?php
if($row['gender']=='male')
{
echo "selected";
}?>
>
Male</option>
                            <option value="female"
<?php
if($row['gender']=='female')
{
echo "selected";
}?>
>
Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">Student ID</label>
                        <input type="text" name="studentId" value="<?php echo $row['studentId']; ?>" required>
                    </div>
                  </div>
                    <div class="form-row">
                   <div class="form-group">
                        <label class="required">Class</label>
                        <select name="class" required>
                            <option value="">Select Class</option>
                            <option value="1"
<?php
if($row['class']=='1')
{
echo "selected";
}?>
>
Class 1</option>
                            <option value="sybca"
<?php
if($row['class']=='2')
{
echo "selected";
}?>
>
Class 2</option>
                            <option value="3"
<?php
if($row['class']=='3')
{
echo "selected";
}?>
>
Class 3</option>
                            <option value="4"
<?php
if($row['class']=='4')
{
echo "selected";
}?>
>
Class 4</option>
                            <option value="5"
<?php
if($row['class']=='5')
{
echo "selected";
}?>
>
Class 5</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">Section</label>
                        <select name="section" required>
                            <option value="">Select Section</option>
                            <option value="A"
<?php
if($row['section']=='A')
{
echo "selected";
}?>
>
A</option>
                            <option value="B"
<?php
if($row['section']=='B')
{
echo "selected";
}?>
>
B</option>
                            <option value="C"
<?php
if($row['section']=='C')
{
echo "selected";
}?>
>
C</option>
                        </select>
                    </div>
</div>
                 <div class="form-row">
                    <div class="form-group">  <label class="required">Phone </label>
                      <input type="number" name="phone" value="<?php echo $row['phone']; ?>" required>
                    </div>  
                    <div class="form-group">
                        <label class="required">Email</label>
                        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
                    </div>
                </div>
               <div class="form-row">
                    <div class="form-group">
                        <label class="required">Address</label>
                        <textarea class="textarea" name="address" required>

<?php echo $row['address']; ?>
</textarea>
                    </div>
                </div>
            </div>             
           
                  <!-- Parent/Guardian Information -->
            <div class="form-section">
                <h2 class="section-title">Parent/Guardian Information</h2>
               <div class="form-row">                 
                    <div class="form-group">
                        <label class="required">Parent/Guardian Phone</label>
                        <input type="text" name="fatherPhone" value="<?php echo $row['fatherPhone']; ?>" required>
                    </div>
                        <div class="form-group">
                        <label class="required">Parent/Guardian Name</label>
                        <input type="text" name="motherName" value="<?php echo $row['motherName']; ?>" required>
                    </div>
                </div>
            </div>
 <div class="form-row">
                    <div class="form-group">
                        <label class="required">Student Photo</label>
                        <input type="file" name="photo" accept="image/*" required>
                    </div>
                  </div>
            </div>
</div>

            <div class="form-buttons">
                <button type="submit" name="update" class="submit-btn">Update</button>          
            </div>
        </form>
    </div>
</body>
</html>
<?php
 if(isset($_POST['update']))
  {
 $sname=$_POST['sname'];
 $dob=$_POST['dob'];
 $gender=$_POST['gender'];
 $studentId=$_POST['studentId'];
 $class=$_POST['class'];
 $section=$_POST['section'];
 $phone=$_POST['phone'];
$email=$_POST['email'];
$address=$_POST['address'];
$fatherPhone=$_POST['fatherPhone'];
$motherName=$_POST['motherName'];
$query="UPDATE addstudent set sname='$sname', dob='$dob', gender='$gender', studentId='$studentId', class='$class', section='$section', phone='$phone', email='$email', address='$address', fatherPhone='$fatherPhone', motherName='$motherName' WHERE id='$id' ";

$data=mysqli_query($conn, $query);
if($data)
{
 echo '<script>alert("Student Record updated.")</script>';
echo "<script>window.location.href ='manage_student.php'</script>";
  }
}
  ?>


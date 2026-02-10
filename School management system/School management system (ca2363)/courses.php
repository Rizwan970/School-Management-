<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Courses</title>
 <link rel="stylesheet" href="courses.css">
   </head>
<body>
<a href="admin.php"></a>
    <header class="header">
        <div class="container">
            <h1>Our Courses</h1>
            <p>Discover your next learning opportunity</p>
        </div>
    </header>

    <div class="container">
        <div class="filters">
            <select class="filter-select">
                <option value="">Select Department></option>
                <option value="cs">Computer Science</option>
                <option value="math">Mathematics</option>
                <option value="science">Science</option>
            </select>

            <select class="filter-select">
                <option value="">Select Level</option>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
            </select>

            <select class="filter-select">
                <option value="">Select Duration</option>
                <option value="short">1-4 weeks</option>
                <option value="medium">5-8 weeks</option>
                <option value="long">9+ weeks</option>
            </select>
        </div>

        <div class="courses-grid">
            <!-- Course 1 -->
            <div class="course-card">
                <div class="course-image">CPJ101</div>
                <div class="course-content">
                    <h2 class="course-title">Introduction to Programming</h2>
                    <p class="course-instructor">Prof.Deepali Khondge</p>
                    <p>Learn the fundamentals of programming with Python and jquery. Perfect for beginners.</p>
                    <div class="course-details">
                        <span class="course-detail">8 weeks</span><span class="course-detail">Beginner</span>
                    </div>
                    <a href="#" class="enroll-btn">Enroll Now</a>
                </div>
            </div>

            <!-- Course 2 -->
            <div class="course-card">
                <div class="course-image">ADV.C201</div>
                <div class="course-content">
                    <h2 class="course-title">Advanced C programming</h2>
                    <p class="course-instructor">Prof.Sunil Gailkwad</p>
                    <p>Master derivatives, integrals, and limits in this comprehensive course.</p>
                    <div class="course-details">
                        <span class="course-detail">12 weeks</span>
                        <span class="course-detail">Intermediate</span>
                    </div>
                    <a href="#" class="enroll-btn">Enroll Now</a>
                </div>
            </div>

            <!-- Course 3 -->
            <div class="course-card">
                <div class="course-image">ADV.JAVA301</div>
                <div class="course-content">
                    <h2 class="course-title">Advanced Java</h2>
                    <p class="course-instructor">Prof.Sonali Deshmukh</p>
                    <p>Explore quantum mechanics and relativity in this advanced java course.</p>
                    <div class="course-details">
                        <span class="course-detail">16 weeks</span>
  <span class="course-detail">Advanced</span>
                    </div>
                    <a href="#" class="enroll-btn">Enroll Now</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

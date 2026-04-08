
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <!-- CSS connected properly -->
    <link rel="stylesheet"  href="style.css" >
</head>
<body>

    <nav>
        <label class="logo">Quality University</label>
        <ul> 
            <li><a href="index.php">Home</a></li>
            <li><a href="admission.php">Admission</a></li>
            <li><a href="Login.php" class="login">Login</a></li>
        </ul>
    </nav>

    <div class="section1">
        <label class="img_text">We provide quality education</label>
        <img  class="main_img" src="image/university.jpg">

    </div>

    <div class="container">
        <div class="image-box">
        <img class="welcome_img" src="image/univ_img.avif" alt="University Image">
      </div>

        <div class="content-box">
        <h1>Welcome to Quality University</h1>
        <p>
            Quality University is committed to providing high-quality education that empowers students with knowledge, skills, and confidence to succeed in their academic and professional lives. We focus on excellence in teaching, innovation, and practical learning to prepare students for real-world challenges.

            Our university offers a supportive learning environment with experienced faculty, modern facilities, and a student-centered approach. At Quality University, we believe in nurturing talent, encouraging critical thinking, and promoting lifelong learning.

            We strive to shape responsible, skilled, and motivated graduates who can make a positive impact on society.
        </p>
        </div>
     </div>

     <!-- --- TEACHERS SECTION --- -->
     <center>
        <h1 class="section-title">Our Teachers</h1>

     </center>

     <div class="container">
        <div  class="row">
            <div class="image-box">
                <img class="teacher" src="image/teacher1.webp" alt="teacher1">
                <p> Our Web Development teacher specializes in building modern, responsive websites and web applications. They focus on practical skills and real-world projects to prepare students for industry needs.
                </p>

            </div>
            <div class="image-box">
                 <img class="teacher" src="image/teacher2.webp" alt="teacher2">
                 <p>
                    Our AI teacher has strong expertise in machine learning and intelligent systems. They guide students to understand advanced concepts through hands-on learning and innovation.
                 </p>

            </div>
            <div class="image-box">
                 <img class="teacher" src="image/teacher3.webp" alt="teacher3">
                 <p> 
                    Our Networking teacher is an expert in computer networks and security fundamentals. They help students gain practical knowledge for designing, managing, and securing network systems.
                 </p>

            </div>
        </div>
     </div>

     <!-- --- OUR COURSES  SECTION --- -->
      <center>
        <h1 class="section-courses">Our Courses</h1>
     </center>
      <div class="container">
        <div  class="row">
            <div class="image-box">
                <img class="course" src="image/AI.webp" alt="AI course">
                 <h2>Artificial Intelligence</h2>
                

            </div>
            <div class="image-box">
                 <img class="course" src="image/networking.jfif" alt="networking course">
                  <h2>Networking</h2>
            </div>
            <div class="image-box">
                 <img class="course" src="image/web.webp" alt="web course">
                  <h2>Web Development</h2>
            </div>
        </div>
     </div>
   <!-- --- OUR Admission Form  SECTION --- -->
    <center> 
        <h1 style="margin-top: 05%;">Admission Form </h1>
    </center>
    <!-- to show message on screen-->
    <?php
    if (isset($_SESSION['success_message'])) {
        echo "<p style='color: green; font-weight: bold;'>" . $_SESSION['success_message'] . "</p>";
        unset($_SESSION['success_message']);
    }
    ?>


    <div align="center" class="admission_form">
        <form  action="data_check.php" method="post">
               <div>
                   <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="full_name" placeholder="Enter your full name">
              </div>

                 <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email">
                </div>

                <div>
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                 </div>

                <div>
                     <label for="message">Message</label>
                     <textarea id="message" name="message" placeholder="Type your message here"></textarea>
                </div>

                <div>
                      <button type="submit"  name="submit">Submit</button>
                 </div>

       </form>


    </div>


     <footer class="main-footer">
           <h3 class="footer_text">Contact Information</h3>
           <div>
                <div> <a href="@gmail">admin123@gmail.com</a> </div>
                <div> <a href="phone">03315098825</a> </div>
           </div>
     </footer>


</body>
</html>

# Quality University Management System

## Overview

**Quality University Management System** is a comprehensive web application built with PHP and MySQL to manage university operations. It provides role-based access for admins, teachers, and students, including user management, course enrollment, admissions, and result viewing.

Key features:
- **Multi-role authentication** (Admin, Teacher, Student)
- **Student/Course/Teacher management**
- **Admission application form**
- **Responsive design** with modern UI
- **Secure database operations** using prepared statements and password hashing

## Technology Stack
- **Backend**: PHP 7+, MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: WAMP (Apache, MySQL, PHP)
- **Security**: Password hashing (PHP `password_hash`), prepared statements, input sanitization

## Project Structure
```
finalproject/
├── config.php              # Database connection & security functions
├── index.php               # Landing page with admission form
├── login.php               # Login interface
├── login_check.php         # Authentication handler
├── public_navbar.php       # Public navigation
├── style.css               # Main stylesheet
├── script.js               # Client-side scripts
├── add_student.php         # Add new student (admin)
├── add_teacher.php         # Add new teacher (admin)
├── add_course.php          # Add new course (admin)
├── adminhome.php           # Admin dashboard
├── teacherhome.php         # Teacher dashboard
├── studenthome.php         # Student dashboard
├── view_student.php        # View students
├── view_teacher.php        # View teachers
├── view_course.php         # View courses
├── student_courses.php     # Student enrolled courses
├── student_results.php     # Student results
├── admission.php           # Admission processing
├── data_check.php          # Data validation
├── delete.php              # Delete records
├── logout.php              # Session logout
├── admin.css               # Admin-specific styles
├── stylelogin.css          # Login page styles
└── images/                 # Assets (university.jpg, teachers, courses)
```

## Database Setup
1. Create MySQL database: `universityproject`
2. Required tables (create based on code usage):
   - `users` (id, username, password, usertype: 'admin'/'teacher'/'student')
   - `students` (fields from add_student.php)
   - `teachers`
   - `courses`
   - Additional tables for enrollments/results (inferred)

Update `config.php` with your DB credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'universityproject');
```

## Installation & Setup
1. **Prerequisites**:
   - WAMP/XAMPP server running (Apache + MySQL)
   - PHP 7+
   - MySQL

2. **Clone/Place files**:
   ```
   Place in C:/wamp/www/finalproject/
   ```

3. **Database**:
   - Import/create `universityproject` DB
   - Run initial SQL for tables (add sample data if needed)

4. **Run**:
   - Start WAMP services
   - Open `http://localhost/finalproject/index.php`

## Features by Role
### Admin
- Add/Edit students, teachers, courses
- View all records
- Dashboard: `adminhome.php`

### Teacher
- View assigned courses/students
- Dashboard: `teacherhome.php`

### Student
- View enrolled courses & results
- Dashboard: `studenthome.php`

### Public
- University landing page
- Admission form submission

## Default Login Credentials (Test)
- Admin: Check `users` table or create via admin panel
- Use secure passwords (hashed)

## Security Implemented
- Prepared statements (`secureInsert()`)
- Password hashing/verification
- Input sanitization (`sanitizeInput()`)
- Session management

## Courses Offered
- Artificial Intelligence
- Networking
- Web Development

## Teachers
- Web Development specialist
- AI/ML expert
- Networking & Security

## Running the Project
```
1. Start WAMP
2. Visit: http://localhost/finalproject/
3. Submit admission form or login
```

## Troubleshooting
- **DB Connection Error**: Check WAMP services & config.php
- **File Not Found**: Ensure paths relative to project root
- **Login Fails**: Verify `users` table & hashed passwords

## Future Improvements
- Full CRUD operations
- File uploads (images/profiles)
- Advanced reporting
- Email notifications

## License
MIT License - Feel free to use/modify.

---

**Built with ❤️ for Quality University**  
**Contact**: admin123@gmail.com | 03315098825


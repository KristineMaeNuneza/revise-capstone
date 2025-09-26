# 🎓 EduBridge - Digital Learning Platform

A comprehensive web-based learning management system designed for elementary students (Grades 1-6) at the University of Cebu Lapu-Lapu and Mandaue (UCLM). The platform focuses on English and Math skills with gamified learning, teacher-made lessons, and interactive quizzes.

## 🌟 Features

### 👨‍💼 **Admin Features**
- User registration (teachers/students with ID numbers and default passwords)
- Subject-based section management
- Lesson approval/rejection with notes
- Password reset and user deletion
- Feedback viewing and management
- Comprehensive leaderboard with filters
- User editing and multiple section assignment

### 👨‍🏫 **Teacher Features**
- Lesson creation with multiple exercise types
- Badge creation and management
- Section selection during lesson creation
- Lesson submission for admin approval
- Student performance tracking
- Feedback submission

### 👨‍🎓 **Student Features**
- Taking lessons assigned to their sections
- Gamified multiple-choice quizzes
- Badge earning system (75% passing score required)
- Score history and level progress
- Section leaderboard
- Feedback submission

## 🛠️ Technology Stack

- **Backend:** PHP 8.2+
- **Database:** MySQL 8.0+
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework:** Bootstrap 5
- **Server:** Apache/Nginx or PHP Built-in Server

## 📋 Prerequisites

Before setting up EduBridge, ensure you have:

1. **PHP 8.2 or higher**
2. **MySQL 8.0 or higher**
3. **Web server** (Apache/Nginx) or **PHP built-in server**
4. **Composer** (optional, for dependency management)

## 🚀 Installation Guide

### Step 1: Download and Extract
1. Download the EduBridge zip file
2. Extract it to your web server directory or local development folder

### Step 2: Database Setup Using XAMPP
1. Start **Apache** and **MySQL** services
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Create a new database named `edubridge`
4. Import the `database.sql` file

### Step 3: Running the Website
1. Open terminal/command prompt
2. Navigate to the the folder you extracted earlier
3. Run: `php -S localhost:8000`
4. Open: `http://localhost:8000` on you browser.

## 👥 Default Users

After setup, you can log in with these default accounts:

### Admin Account
- **Email:** admin@edubridge.com
- **Password:** password123
- **Role:** Admin

### Teacher Account
- **Email:** teacher@edubridge.com  
- **Password:** password123
- **Role:** Teacher

### Student Account
- **Email:** student@edubridge.com
- **Password:** password123
- **Role:** Student

## 🎯 Quick Start Guide

### For Admins:
1. Login as admin
2. Go to "Manage Users" to register new teachers/students
3. Go to "Manage Sections" to create sections
4. Go to "Review Lessons" to approve teacher-created lessons
5. Go to "View Leaderboard" to see student performance

### For Teachers:
1. Login as teacher
2. Go to "Manage Badges" to create badges
3. Go to "Create Lesson" to create new lessons
4. Go to "My Lessons" to view lesson status
5. Go to "Student Performance" to track student progress

### For Students:
1. Login as student
2. Go to "My Lessons" to see available lessons
3. Take lessons and complete quizzes
4. View earned badges and leaderboard
5. Submit feedback about the platform

## 📁 Project Structure

```
edubridge/
├── admin/                   # Admin functionality
│   ├── dashboard.php        # Admin dashboard
│   ├── users.php            # User management
│   ├── sections.php         # Section management
│   ├── lessons.php          # Lesson approval
│   ├── feedback.php         # Feedback viewing
│   └── leaderboard.php      # Admin leaderboard
├── teacher/                 # Teacher functionality
│   ├── dashboard.php        # Teacher dashboard
│   ├── badges.php           # Badge management
│   ├── create_lesson.php    # Lesson creation
│   ├── lessons.php          # Lesson management
│   ├── edit_lesson.php      # Lesson editing
│   ├── view_performance.php # Student performance
│   └── feedback.php         # Teacher feedback
├── student/                 # Student functionality
│   ├── dashboard.php        # Student dashboard
│   ├── lessons.php          # Student lessons
│   ├── badges.php           # Student badges
│   ├── leaderboard.php      # Student leaderboard
│   ├── take_lesson.php      # Lesson taking
│   └── feedback.php         # Student feedback
├── includes/                # Shared components
│   ├── header.php           # Common header
│   ├── footer.php           # Common footer
│   └── auth.php             # Authentication
├── config/                  # Configuration
│   └── db.php               # Database connection
├── assets/                  # Static assets
│   └── images/              # Uploaded images
├── index.php                # Landing page
├── login.php                # Login system
├── logout.php               # Logout
├── profile.php              # Profile management
├── feedback.php             # Unified feedback
├── update_database.php      # Database update script
└── database.sql             # Database schema
```

## 🔧 Database Schema

### Core Tables:
- **`users`** - User accounts (admin, teacher, student)
- **`sections`** - Class sections with subject and grade level
- **`student_sections`** - Many-to-many relationship between students and sections
- **`badges`** - Achievement badges created by teachers
- **`lessons`** - Teacher-created lessons with exercises
- **`student_progress`** - Student lesson completion and scores
- **`feedback`** - User feedback and ratings

## 🎨 Design Features

- **Color Palette:** Purple gradient theme (#8E7DBE, #8F87F1, #C68EFD, #E9A5F1, #FED2E2)
- **Responsive Design:** Works on desktop and tablet
- **Gamification:** XP system, badges, leaderboards
- **User-Friendly:** Intuitive navigation with emojis and clear labels

## 🐛 Troubleshooting

### Common Issues:

1. **"Database connection failed"**
   - Check MySQL service is running
   - Verify database credentials in `config/db.php`
   - Ensure database `edubridge` exists

2. **"Table doesn't exist"**
   - Run `http://localhost:8000/update_database.php` to create missing tables
   - Check if database was properly imported

3. **"Upload failed"**
   - Ensure `assets/images/` folder exists and is writable
   - Check file permissions

4. **"Page not found"**
   - Verify web server is running
   - Check file paths and URL structure
   - Ensure PHP is properly configured

### Database Update:
If you encounter database errors, always run:
```
http://localhost:8000/update_database.php
```

## 📞 Support

For technical support or questions:
1. Check the troubleshooting section above
2. Verify all prerequisites are installed
3. Ensure database is properly configured
4. Run the database update script if needed

## 🚀 Deployment

### For Production:
1. Update database credentials in `config/db.php`
2. Set proper file permissions for `assets/images/`
3. Configure web server (Apache/Nginx)
4. Enable HTTPS for security
5. Set up regular database backups

### For Development:
1. Use PHP built-in server: `php -S localhost:8000`
2. Access via: `http://localhost:8000`
3. Database updates: `http://localhost:8000/update_database.php`

---

**🎓 EduBridge - Empowering Education Through Technology**

*Developed for University of Cebu Lapu-Lapu and Mandaue (UCLM)* 
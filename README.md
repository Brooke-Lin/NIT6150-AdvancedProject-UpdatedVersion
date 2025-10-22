**NIT6150 - UpdatedVersion - AdvancedProject: Book2Drive App**
-
A comprehensive, full-stack web application for driving schools to efficiently organize student and instructor information, manage lesson bookings, and track practice notes.

**Overview**
-
Book2Drive is an advanced web-based booking management system designed for No Yelling Driving School. 
This project is an evolution of my previous university work, which was a static HTML/CSS/JS prototype. 
Based on feedback after my final presentation, I improved the system by adding a backend database and PHP code, enabling persistent data storage, 
user authentication, and a more robust, professional solution for real-world use.

**Key improvements from previous version**
-
Previous Version:
* Built with HTML, CSS, and JavaScript only
* Static content, no backend/database, no login or account creation
* Limited interactivity and no persistent data

Current Version:
* Full-stack application with PHP backend
* MySQL database integration via phpMyAdmin
* User authentication (register/login) and session management
* Role-based access (Student & Instructor dashboards)
* Dynamic data management for students, instructors, and bookings
* Real-time notifications and practice notes
* Responsive, mobile-friendly UI
* Deployed on InfinityFree for public demo

**Features**
-
* Both students and instructors can register accounts using their personal email addresses.
* The homepage displays a red notification badge at the top right of the notification button, indicating the number of unread messages for the user.
* Students can book lessons with their preferred instructor; the time selection field displays each instructor’s available times.
* Once a lesson is successfully booked, the lesson details are displayed on both the student’s and instructor’s "My Lessons" pages.
* Both students and instructors have the ability to cancel lessons, provided the cancellation occurs at least 24 hours before the scheduled lesson time.
* After a lesson is completed, instructors can write and submit practice notes for their students.
* Once a practice note is submitted by the instructor, the student will receive the note in their "Practice Notes" page.
* Both students and instructors can update their personal information, including name, phone number, and license type via their profile page.
* For every key action (booking a lesson, canceling a lesson, submitting or deleting a practice note, updating profile information, etc.), a notification message is sent to both the student’s and instructor’s notification pages.
* In the notification page, both students and instructors can delete messages or mark them as read.
* All user information, notes, lessons, and notifications are securely stored in the backend database using phpMyAdmin.


**Built With**
-
* Frontend: HTML, CSS , JavaScript
* Backend: PHP, MySQL, phpMyAdmin
* Hosting: InfinityFree (free PHP/MySQL hosting)


**Database Structure**
-
* users: User accounts and profile information
* instructor: Instructor details and contact information
* book_lesson: Lesson booking records
* notifications: User notification system
* practice_notes: Instructor notes for student lessons


**Live Demo Link**
-
https://book2drive.gt.tc/

**Project Motivation**
-
"After graduating, I wanted to make this project more complete and learn backend/database skills. 
This version demonstrates my ability to build a real-world, full-stack web application with authentication, 
data management, and a professional user experience."

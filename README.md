**Book 2 Drive**
-
Book 2 Drive is a full-stack booking management system for a driving school. It lets students and instructors manage lesson bookings, practice notes, profiles, and notifications through a PHP and MySQL backend.

**Overview**
-
This project started as a simple prototype and later grew into a personal full-stack web application. I have a strong interest in frontend development, and I also wanted to build my backend skills, so I looked for a real local business problem that I could model in a practical way.

While researching local driving schools online, I found "No Yelling Driving School" and read public Google reviews that highlighted communication issues. In particular, some students mentioned that their messages were not answered or that they did not receive lesson cancellation notifications in time. That made me think about how a clearer digital system could improve the overall experience for both students and instructors.

To explore that idea, I designed and developed Book 2 Drive as a prototype mobile-friendly application using HTML, CSS, and JavaScript for the interface, with PHP and MySQL for the backend. The project demonstrates how a more reliable notification and booking system could help reduce missed messages, improve cancellation communication, and provide a better user experience.

## Database Schema
-
### Entity Relationship Diagram (ERD)

![Book 2 Drive ERD](Book_2_Drive%20-%20ERD.png)

**Key improvements from previous version**
-
Previous Version:
* Built with HTML, CSS, and JavaScript only
* Static content, no backend/database, no login or account creation
* Limited interactivity and no persistent data

Current Version:
* Full-stack application with PHP backend
* MySQL database integration through phpMyAdmin
* User authentication and session management
* Role-based access for students and instructors
* Dynamic booking, lesson, notification, and practice note management
* Mobile-friendly interface designed for a clean user experience

**Features**
-
* Students and instructors can register using their personal email addresses.
* The homepage includes a notification badge that shows unread messages.
* Students can book lessons with available instructors and time slots.
* Booked lessons appear in both the student and instructor lesson pages.
* Lessons can be cancelled before the 24-hour cutoff.
* Instructors can write practice notes after a lesson.
* Students can view submitted practice notes in their account.
* Users can update profile information such as name, phone number, and license type.
* Notifications are created for key actions such as bookings, cancellations, profile updates, and practice note changes.
* Users can mark notifications as read or delete them.
* All records are stored in the MySQL database through phpMyAdmin.


**Built With**
-
* Frontend: HTML, CSS , JavaScript
* Backend: PHP, MySQL
* Database Management: phpMyAdmin


**Database Structure**
-
* `users`: User accounts and profile information
* `instructor`: Instructor details and contact information
* `book_lesson`: Lesson booking records
* `notifications`: User notification system
* `practice_notes`: Instructor notes for student lessons


**Application Pages**
-
* `index.php` - Home page
* `login_register.php` - Login and registration page
* `student_page.php` - Student dashboard
* `instructor_page.php` - Instructor dashboard
* `book_lesson.php` - Lesson booking page
* `my_lesson.php` - My lessons page
* `student_practice_notes.php` - Student practice notes page
* `instructor_practice_notes.php` - Instructor practice notes page
* `my_profile.php` - Profile page
* `notifications.php` - Notifications page
* `logout.php` - Logout handler


**Project Motivation**
-
"I built Book 2Drive to combine my frontend and backend interests into one practical project. I used a local driving school scenario to identify a real communication problem, then designed a mobile-friendly booking prototype that demonstrates how improved notifications and lesson management could create a better user experience."










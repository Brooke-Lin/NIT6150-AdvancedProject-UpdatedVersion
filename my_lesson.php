<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Define role safely
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Student';
$user_email = $_SESSION['email'];

// Get current user's ID and info from users table
$conn = new mysqli('localhost', 'root', '', 'users_db');
$current_user_id = null;
$instructor_id = null;

if (!$conn->connect_error) {
    // Get user ID from users table (check column names match your actual table)
    $stmt = $conn->prepare("SELECT id, full_name, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        $current_user_id = $user['id'];
        $role = $user['role']; // Use role from database
        
        // If instructor, get their instructor_id from instructor table
        if ($role === 'Instructor') {
            $conn_test = new mysqli('localhost', 'root', '', 'book2drive');
            $inst_stmt = $conn_test->prepare("SELECT id FROM instructor WHERE name = ?");
            $inst_stmt->bind_param('s', $user['full_name']);
            $inst_stmt->execute();
            $inst_result = $inst_stmt->get_result();
            if ($inst_row = $inst_result->fetch_assoc()) {
                $instructor_id = $inst_row['id'];
            }
            $inst_stmt->close();
            $conn_test->close();
        }
    }
    $stmt->close();
    $conn->close();
}

// Handle lesson cancellation
$cancelled_lesson_id = null;
$cancel_success = '';
$cancel_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_lesson'])) {
    $lesson_id = $_POST['lesson_id'];
    $lesson_datetime = $_POST['lesson_datetime'];
    $cancelled_lesson_id = $lesson_id;
    
    // Check if lesson is more than 24 hours away
    $lesson_timestamp = strtotime($lesson_datetime);
    $current_timestamp = time();
    $hours_until_lesson = ($lesson_timestamp - $current_timestamp) / 3600;

    if ($hours_until_lesson > 24) {
    $conn = new mysqli('localhost', 'root', '', 'book2drive');
        // Get lesson details before deleting
        $info_stmt = $conn->prepare("SELECT bl.lesson_date, bl.lesson_time, bl.user_id, bl.instructor_id, u.full_name as student_name, i.name as instructor_name FROM book_lesson bl LEFT JOIN users_db.users u ON bl.user_id = u.id LEFT JOIN instructor i ON bl.instructor_id = i.id WHERE bl.id = ?");
        $info_stmt->bind_param('i', $lesson_id);
        $info_stmt->execute();
        $info_result = $info_stmt->get_result();
        $lesson_info = $info_result->fetch_assoc();
        $info_stmt->close();

        // Delete the lesson booking
        $delete_stmt = $conn->prepare("DELETE FROM book_lesson WHERE id = ?");
        $delete_stmt->bind_param('i', $lesson_id);

        if ($delete_stmt->execute()) {
            $formatted_date = date('M d, Y', strtotime($lesson_info['lesson_date']));
            $formatted_time = date('g:i A', strtotime($lesson_info['lesson_time']));

            // Get user IDs
            $student_user_id = $lesson_info['user_id'];
            $instructor_id = $lesson_info['instructor_id'];
            // Get instructor's user_id from session if role is Instructor
            $instructor_user_id = null;
            if ($role === 'Instructor') {
                $instructor_user_id = $current_user_id;
            } else {
                // If student, get instructor's user_id by email (from instructor table)
                $conn_users = new mysqli('localhost', 'root', '', 'users_db');
                $stmt_inst = $conn_users->prepare("SELECT id FROM users WHERE full_name = ?");
                $stmt_inst->bind_param('s', $lesson_info['instructor_name']);
                $stmt_inst->execute();
                $result_inst = $stmt_inst->get_result();
                if ($inst_user = $result_inst->fetch_assoc()) {
                    $instructor_user_id = $inst_user['id'];
                }
                $stmt_inst->close();
                $conn_users->close();
            }

            // Notify the other party and self
            if ($role === 'Instructor') {
                // Instructor cancels: notify student and instructor
                $notification_message_student = "Your lesson with instructor " . $lesson_info['instructor_name'] . " on " . $formatted_date . " at " . $formatted_time . " was cancelled by the instructor.";
                $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'cancellation')");
                $notif_stmt->bind_param('is', $student_user_id, $notification_message_student);
                $notif_stmt->execute();
                $notif_stmt->close();
                // Also notify instructor (self)
                $notification_message_instructor = "You cancelled the lesson with student " . $lesson_info['student_name'] . " on " . $formatted_date . " at " . $formatted_time . ".";
                $notif_stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'cancellation')");
                $notif_stmt2->bind_param('is', $instructor_user_id, $notification_message_instructor);
                $notif_stmt2->execute();
                $notif_stmt2->close();
            } else {
                // Student cancels: notify instructor and student
                $notification_message_instructor = "Your student " . $lesson_info['student_name'] . " cancelled the lesson scheduled for " . $formatted_date . " at " . $formatted_time . ".";
                $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'cancellation')");
                $notif_stmt->bind_param('is', $instructor_user_id, $notification_message_instructor);
                $notif_stmt->execute();
                $notif_stmt->close();
                // Also notify student (self)
                $notification_message_student = "You cancelled your lesson with instructor " . $lesson_info['instructor_name'] . " scheduled for " . $formatted_date . " at " . $formatted_time . ".";
                $notif_stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'cancellation')");
                $notif_stmt2->bind_param('is', $student_user_id, $notification_message_student);
                $notif_stmt2->execute();
                $notif_stmt2->close();
            }

            $cancel_success = "Lesson cancelled successfully!";
        } else {
            $cancel_error = "Error cancelling lesson.";
        }

        $delete_stmt->close();
        $conn->close();
    } else {
        $cancel_error = "Cannot cancel lessons within 24 hours of the scheduled time.";
    }
}

// Fetch lessons based on role
$lessons = [];
$conn = new mysqli('localhost', 'root', '', 'book2drive');

if (!$conn->connect_error && $current_user_id) {
    if ($role === 'Instructor' && $instructor_id) {
        // Instructor view: Show all lessons booked with this instructor
        $stmt = $conn->prepare("
            SELECT bl.id, bl.lesson_date, bl.lesson_time, bl.user_id, u.full_name AS student_name
            FROM book_lesson bl
            LEFT JOIN users_db.users u ON bl.user_id = u.id
            WHERE bl.instructor_id = ?
            ORDER BY bl.lesson_date ASC, bl.lesson_time ASC
        ");
        $stmt->bind_param('i', $instructor_id);
    } else {
        // Student view: Show all lessons booked by this student
        $stmt = $conn->prepare("
            SELECT bl.id, bl.lesson_date, bl.lesson_time, bl.instructor_id, i.name AS instructor_name
            FROM book_lesson bl
            LEFT JOIN instructor i ON bl.instructor_id = i.id
            WHERE bl.user_id = ?
            ORDER BY bl.lesson_date ASC, bl.lesson_time ASC
        ");
        $stmt->bind_param('i', $current_user_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $lessons[] = $row;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Lesson Page</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <script>
        function confirmCancel(lessonId) {
            if (confirm('Are you sure you want to cancel this lesson? This action cannot be undone.')) {
                // Add a small delay to show the success message briefly before hiding
                setTimeout(function() {
                    const lessonDiv = document.getElementById('lesson-' + lessonId);
                    if (lessonDiv) {
                        lessonDiv.style.transition = 'opacity 0.5s ease-out';
                        lessonDiv.style.opacity = '0';
                        setTimeout(function() {
                            lessonDiv.style.display = 'none';
                        }, 500);
                    }
                }, 100);
                return true;
            }
            return false;
        }
    </script>
    <div class="background-wrapper">
        <main class="main-wrapper">
            <div class="subpage" id="my-lesson-page">
                <div class="btn-container">
                    <button class="back-btn" onclick="window.location.href='<?php echo ($role === 'Instructor') ? 'instructor_page.php' : 'student_page.php'; ?>'">Back</button>
                    <h1 class="page-title">My Lessons</h1>
                </div>

                <div class="content-container">
                    <?php if (empty($lessons)): ?>
                        <p style="text-align: center; margin-top: 20px; color: white;">You have no <?php echo $role === 'Instructor' ? 'scheduled' : 'booked'; ?> lessons.</p>
                    <?php else: ?>
                        <?php 
                        $lesson_number = 1;
                        foreach ($lessons as $lesson): 
                            // Calculate if lesson is more than 24 hours away
                            $lesson_datetime = $lesson['lesson_date'] . ' ' . $lesson['lesson_time'];
                            $lesson_timestamp = strtotime($lesson_datetime);
                            $current_timestamp = time();
                            $hours_until_lesson = ($lesson_timestamp - $current_timestamp) / 3600;
                            $can_cancel = $hours_until_lesson > 24;
                        ?>
                        <div class="lesson-container" id="lesson-<?php echo $lesson['id']; ?>">
                            <table class="my-lessons-table">
                                <tr>
                                    <th>Lesson:</th>
                                    <td><?php echo $lesson_number++; ?></td>
                                </tr>
                                <tr>
                                    <th>Date:</th>
                                    <td><?php echo date('M d, Y', strtotime($lesson['lesson_date'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Time:</th>
                                    <td><?php echo date('g:i A', strtotime($lesson['lesson_time'])); ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $role === 'Instructor' ? 'Student:' : 'Instructor:'; ?></th>
                                    <td>
                                        <?php 
                                        if ($role === 'Instructor') {
                                            echo htmlspecialchars($lesson['student_name'] ? $lesson['student_name'] : 'Unknown Student');
                                        } else {
                                            echo htmlspecialchars($lesson['instructor_name'] ? $lesson['instructor_name'] : 'Unknown Instructor');
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <form method="POST" class="cancel-form" onsubmit="return confirmCancel(<?php echo $lesson['id']; ?>)">
                                            <input type="hidden" name="lesson_id" value="<?php echo $lesson['id']; ?>">
                                            <input type="hidden" name="lesson_datetime" value="<?php echo $lesson_datetime; ?>">
                                            <div class="cancel-actions">
                                                <?php if ($can_cancel): ?>
                                                    <button type="submit" name="cancel_lesson" class="cancel-btn">Cancel Lesson</button>
                                                <?php else: ?>
                                                    <button type="button" class="cancel-btn-disabled" disabled title="Cannot cancel within 24 hours">Cancel Lesson (Not Available)</button>
                                                <?php endif; ?>
                                                
                                                <?php if ($cancelled_lesson_id == $lesson['id'] && $cancel_success): ?>
                                                    <span class="success-message cancel-message">✓ <?php echo htmlspecialchars($cancel_success); ?></span>
                                                <?php endif; ?>
                                                <?php if ($cancelled_lesson_id == $lesson['id'] && $cancel_error): ?>
                                                    <span class="error-message cancel-message">✗ <?php echo htmlspecialchars($cancel_error); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <script>
        // Auto-hide cancel messages after 5 seconds
        window.addEventListener('DOMContentLoaded', function() {
            const cancelMessages = document.querySelectorAll('.cancel-message');
            cancelMessages.forEach(function(message) {
                setTimeout(function() {
                    message.style.transition = 'opacity 0.5s ease-out';
                    message.style.opacity = '0';
                    setTimeout(function() {
                        message.style.display = 'none';
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>

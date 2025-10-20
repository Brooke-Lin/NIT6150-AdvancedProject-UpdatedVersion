<?php


session_start();
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}

// Booking handler
$booking_message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['date'], $_POST['time'], $_POST['preferred_instructor']) && !empty($_POST['time'])) {
    // Connect to database
    $conn = new mysqli('localhost', 'root', '', 'book2drive');
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }

    // Get user info from database
    $user_email = $_SESSION['email'];
    $conn_users = new mysqli('localhost', 'root', '', 'users_db');
    $stmt_user = $conn_users->prepare("SELECT id FROM users WHERE email = ?");
    $stmt_user->bind_param('s', $user_email);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $user = $result_user->fetch_assoc();
    $user_id = $user['id'];
    $stmt_user->close();
    $conn_users->close();
    
    $instructor_name = $conn->real_escape_string($_POST['preferred_instructor']);
    $lesson_date = $_POST['date'];
    $lesson_time = $_POST['time'];
    $status = 'pending';

    // Get instructor_id (simple way)
    $instructor_id = 1;
    if ($instructor_name === 'Jack Morrison') $instructor_id = 2;
    if ($instructor_name === 'Gabby Kanizay') $instructor_id = 3;

    // Check if the time slot is already booked
    $check_stmt = $conn->prepare("SELECT id FROM book_lesson WHERE instructor_id = ? AND lesson_date = ? AND lesson_time = ? AND (status IS NULL OR LOWER(status) <> 'canceled')");
    $check_stmt->bind_param('iss', $instructor_id, $lesson_date, $lesson_time);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        $booking_message = 'Sorry, this time slot is already booked. Please select another time.';
        $message_type = 'error';
    } else {
        // Time slot is available, proceed with booking
        $stmt = $conn->prepare("INSERT INTO book_lesson (user_id, instructor_id, lesson_date, lesson_time, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('iisss', $user_id, $instructor_id, $lesson_date, $lesson_time, $status);
        if ($stmt->execute()) {
            // Get the lesson_id that was just created
            $lesson_id = $conn->insert_id;
            
            // Automatically create an empty practice note for this lesson
            $note_stmt = $conn->prepare("INSERT INTO practice_notes (lesson_id, instructor_id, student_id, lesson_date, lesson_time, note_content) VALUES (?, ?, ?, ?, ?, '')");
            $note_stmt->bind_param('iiiss', $lesson_id, $instructor_id, $user_id, $lesson_date, $lesson_time);
            $note_stmt->execute();
            $note_stmt->close();
            

            // Add notification for student
            $formatted_date = date('M d, Y', strtotime($lesson_date));
            $formatted_time = date('g:i A', strtotime($lesson_time));
            $notification_message = "You successfully booked a lesson with " . $instructor_name . " on " . $formatted_date . " at " . $formatted_time . ".";
            $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'booking')");
            $notif_stmt->bind_param('is', $user_id, $notification_message);
            $notif_stmt->execute();
            $notif_stmt->close();

            // Add notification for instructor
            // Get instructor's user_id from users_db
            $conn_users = new mysqli('localhost', 'root', '', 'users_db');
            $stmt_inst = $conn_users->prepare("SELECT id FROM users WHERE full_name = ?");
            $stmt_inst->bind_param('s', $instructor_name);
            $stmt_inst->execute();
            $result_inst = $stmt_inst->get_result();
            if ($inst_user = $result_inst->fetch_assoc()) {
                $instructor_user_id = $inst_user['id'];
                $inst_notification = "A new lesson was booked by " . $user_email . " for " . $formatted_date . " at " . $formatted_time . ".";
                $notif_stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'booking')");
                $notif_stmt2->bind_param('is', $instructor_user_id, $inst_notification);
                $notif_stmt2->execute();
                $notif_stmt2->close();
            }
            $stmt_inst->close();
            $conn_users->close();
            
            $booking_message = 'Booking successful!';
            $message_type = 'success';
        } else {
            $booking_message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
        $stmt->close();
    }
    
    $check_stmt->close();
    $conn->close();
}

// Ensure $role is defined for the Back button logic
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Student';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Lesson Page</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <div class="background-wrapper">
        <main class="main-wrapper">

            <div class="subpage" id="book-lesson-page">
                <div class="btn-container">
                    <button class="back-btn" onclick="window.location.href='<?php echo ($role === 'Instructor') ? 'instructor_page.php' : 'student_page.php'; ?>'">Back</button>
                    <h1 class="page-title">Book a Lesson</h1>
                </div>

                <div class="content-container">
                    <?php
                    // All possible times
                    $all_times = [
                        "09:00", "09:30", "10:00", "10:30", "11:00", "11:30",
                        "12:00", "12:30", "13:00", "13:30", "14:00", "14:30",
                        "15:00", "15:30", "16:00"
                    ];

                    // Map instructor name to ID
                    $instructor_map = [
                        "Aden Clare" => 1,
                        "Jack Morrison" => 2,
                        "Gabby Kanizay" => 3
                    ];

                    $selected_instructor = isset($_POST['preferred_instructor']) ? $_POST['preferred_instructor'] : '';
                    $selected_date = isset($_POST['date']) ? $_POST['date'] : '';
                    $instructor_id = isset($instructor_map[$selected_instructor]) ? $instructor_map[$selected_instructor] : null;

                    // Get booked times for selected instructor and date
                    $booked_times = [];
                    if ($instructor_id && $selected_date) {
                        $conn = new mysqli('localhost', 'root', '', 'book2drive');
                        if (!$conn->connect_error) {
                            $stmt = $conn->prepare("SELECT lesson_time FROM book_lesson WHERE instructor_id = ? AND lesson_date = ? AND (status IS NULL OR LOWER(status) <> 'canceled')");
                            $stmt->bind_param('is', $instructor_id, $selected_date);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            while ($row = $result->fetch_assoc()) {
                                // Convert time format from HH:MM:SS to HH:MM for comparison
                                $time = substr($row['lesson_time'], 0, 5);
                                $booked_times[] = $time;
                            }
                            $stmt->close();
                            $conn->close();
                        }
                    }
                    
                    ?>
                    <form method="post" class="form-box">
                        <label>Date</label>
                        <input type="date" name="date" id="date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($selected_date); ?>" onchange="this.form.submit()" required>
                        <label>Preferred Instructor</label>
                        <select name="preferred_instructor" onchange="this.form.submit()" required>
                            <option value="">--Select Instructor--</option>
                            <?php foreach ($instructor_map as $name => $id): ?>
                                <option value="<?php echo $name; ?>" <?php if ($selected_instructor == $name) echo 'selected'; ?>><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label>Time</label>
                        <select name="time" id="time" required>
                            <option value="">--Select Time--</option>
                            <?php foreach ($all_times as $time): ?>
                                <option value="<?php echo $time; ?>" <?php if (in_array($time, $booked_times)) echo 'disabled'; ?>>
                                    <?php echo $time; ?><?php if (in_array($time, $booked_times)) echo ' (Unavailable)'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <?php if ($booking_message): ?>
                            <p id="booking-message" style="color:<?php echo $message_type === 'success' ? 'green' : 'red'; ?>; margin-top: 10px;">
                                <?php echo htmlspecialchars($booking_message); ?>
                            </p>
                        <?php endif; ?>
                        
                        <button type="submit" class="update-btn">Book Now</button>
                    </form>
                </div>
                
            </div>

        </main>
    </div>
    <script>
        // Auto-hide booking message after 5 seconds
        window.addEventListener('DOMContentLoaded', function() {
            const bookingMessage = document.getElementById('booking-message');
            if (bookingMessage) {
                setTimeout(function() {
                    bookingMessage.style.transition = 'opacity 0.5s ease-out';
                    bookingMessage.style.opacity = '0';
                    setTimeout(function() {
                        bookingMessage.style.display = 'none';
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>
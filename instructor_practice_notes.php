<?php

session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'Instructor') {
    header("Location: index.php");
    exit();
}

require_once 'config.php';

// Get instructor info
$instructor_email = $_SESSION['email'];
$stmt = $conn->prepare("SELECT id, full_name FROM users WHERE email = ?");
$stmt->bind_param('s', $instructor_email);
$stmt->execute();
$result = $stmt->get_result();
$instructor_user = $result->fetch_assoc();
$instructor_user_id = $instructor_user['id'];
$instructor_name = $instructor_user['full_name'];
$stmt->close();

// Get instructor_id from instructor table in test database
$instructor_id = null;
$conn_test = new mysqli('localhost', 'root', '', 'book2drive');
$inst_stmt = $conn_test->prepare("SELECT id FROM instructor WHERE name = ?");
$inst_stmt->bind_param('s', $instructor_name);
$inst_stmt->execute();
$inst_result = $inst_stmt->get_result();
if ($inst_row = $inst_result->fetch_assoc()) {
    $instructor_id = $inst_row['id'];
}
$inst_stmt->close();
$conn_test->close();

// Check if instructor exists in database
if (!$instructor_id) {
    die("Error: Instructor profile not found. Please contact the administrator.");
}

// Handle note submission
$submitted_note_id = null;
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_note'])) {
    $note_id = $_POST['note_id'];
    $note_content = $_POST['note_content'];
    $submitted_note_id = $note_id;
    
    $conn = new mysqli('localhost', 'root', '', 'book2drive');
    
    // Get student_id and lesson details for notification
    $info_stmt = $conn->prepare("SELECT student_id, lesson_date, lesson_time FROM practice_notes WHERE id = ?");
    $info_stmt->bind_param('i', $note_id);
    $info_stmt->execute();
    $info_result = $info_stmt->get_result();
    $note_info = $info_result->fetch_assoc();
    $student_id = $note_info['student_id'];
    $info_stmt->close();
    
    // Only update the practice note with the content (do NOT delete lesson or note)
    $update_stmt = $conn->prepare("UPDATE practice_notes SET note_content = ? WHERE id = ?");
    $update_stmt->bind_param('si', $note_content, $note_id);
    
    if ($update_stmt->execute()) {
        // Add notification for student about new practice note
        $formatted_date = date('M d, Y', strtotime($note_info['lesson_date']));
        $formatted_time = date('g:i A', strtotime($note_info['lesson_time']));
        $notification_message = "Your instructor " . $instructor_name . " submitted a practice note for your lesson on " . $formatted_date . " at " . $formatted_time . ".";
        $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'note_submitted')");
        $notif_stmt->bind_param('is', $student_id, $notification_message);
        $notif_stmt->execute();
        $notif_stmt->close();
        
        $success_message = "Note saved successfully!";
    } else {
        $error_message = "Error saving note.";
    }
    
    $update_stmt->close();
    $conn->close();
}

// Get all practice notes for this instructor
$notes = [];
$conn = new mysqli('localhost', 'root', '', 'book2drive');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("
    SELECT pn.id, pn.lesson_id, pn.student_id, pn.lesson_date, pn.lesson_time, pn.note_content, u.full_name AS student_name
    FROM practice_notes pn
    LEFT JOIN users_db.users u ON pn.student_id = u.id
    INNER JOIN book_lesson bl ON pn.lesson_id = bl.id
    WHERE pn.instructor_id = ?
    ORDER BY pn.lesson_date ASC, pn.lesson_time ASC
");
$stmt->bind_param('i', $instructor_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $notes[] = $row;
}
$stmt->close();
$conn->close();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Practice Notes</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <div class="background-wrapper">
        <main class="main-wrapper">
            <div class="subpage" id="instructor-notes-page">
                <div class="btn-container">
                    <button class="back-btn" onclick="window.location.href='instructor_page.php'">Back</button>
                    <h1 class="page-title">Practice Notes</h1>
                </div>

                <div class="content-container">
                    
                    <?php if (empty($notes)): ?>
                        <p class="empty-state">No lessons scheduled yet.</p>
                    <?php else: ?>
                        <?php foreach ($notes as $note): ?>
                            <div class="notes-section" id="note-section-<?php echo $note['id']; ?>">
                                <form method="POST" onsubmit="hideNoteSection(<?php echo $note['id']; ?>)">
                                    <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                                    
                                    <h3>Student: <span><?php echo htmlspecialchars($note['student_name']); ?></span></h3>
                                    <h3>Date: <span><?php echo date('l, F d, Y', strtotime($note['lesson_date'])); ?></span></h3>
                                    <h3>Time: <span><?php echo date('g:i A', strtotime($note['lesson_time'])); ?></span></h3>
                                    <label for="note_<?php echo $note['id']; ?>">Note: </label>
                                    <textarea id="note_<?php echo $note['id']; ?>" name="note_content" rows="4" cols="50"><?php echo htmlspecialchars($note['note_content']); ?></textarea>
                                    <div class="notes-actions">
                                        <?php if ($submitted_note_id == $note['id'] && $success_message): ?>
                                            <span class="success-message">✓ <?php echo htmlspecialchars($success_message); ?></span>
                                        <?php endif; ?>
                                        <?php if ($submitted_note_id == $note['id'] && $error_message): ?>
                                            <span class="error-message">✗ <?php echo htmlspecialchars($error_message); ?></span>
                                        <?php endif; ?>
                                        <button type="submit" name="submit_note" class="submit-btn">Submit</button>
                                    </div>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>

            </div>
    </div>
    
    <script>
        function hideNoteSection(noteId) {
            // Add a small delay to show the success message briefly before hiding
            setTimeout(function() {
                const section = document.getElementById('note-section-' + noteId);
                if (section) {
                    section.style.transition = 'opacity 0.5s ease-out';
                    section.style.opacity = '0';
                    setTimeout(function() {
                        section.style.display = 'none';
                    }, 500);
                }
            }, 100);
        }
    </script>
</body>
</html>


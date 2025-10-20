<?php


session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'Student') {
    header("Location: index.php");
    exit();
}

// Get student info
$student_email = $_SESSION['email'];
$conn_users = new mysqli('localhost', 'root', '', 'users_db');
$stmt = $conn_users->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $student_email);
$stmt->execute();
$result = $stmt->get_result();
$student_user = $result->fetch_assoc();
$student_id = $student_user['id'];
$stmt->close();
$conn_users->close();

// Handle note deletion
$deleted_note_id = null;
$delete_success = '';
$delete_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_note'])) {
    $note_id = $_POST['note_id'];
    $lesson_id = $_POST['lesson_id'];
    $deleted_note_id = $note_id;
    
    $conn = new mysqli('localhost', 'root', '', 'book2drive');
    
    // Get note details before deleting
    $info_stmt = $conn->prepare("SELECT lesson_date, lesson_time, instructor_id FROM practice_notes WHERE id = ?");
    $info_stmt->bind_param('i', $note_id);
    $info_stmt->execute();
    $info_result = $info_stmt->get_result();
    $note_info = $info_result->fetch_assoc();
    $info_stmt->close();
    
    // Delete the practice note (but keep the lesson booking)
    $delete_note_stmt = $conn->prepare("DELETE FROM practice_notes WHERE id = ?");
    $delete_note_stmt->bind_param('i', $note_id);
    
    if ($delete_note_stmt->execute()) {
        // Note: We do NOT delete the lesson from book_lesson table
        // The lesson booking remains, only the practice note is removed
        
        // Add notification for deletion
        $formatted_date = date('M d, Y', strtotime($note_info['lesson_date']));
        $formatted_time = date('g:i A', strtotime($note_info['lesson_time']));
        $notification_message = "You deleted a practice note for your lesson on " . $formatted_date . " at " . $formatted_time . ".";
        $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'note_deleted')");
        $notif_stmt->bind_param('is', $student_id, $notification_message);
        $notif_stmt->execute();
        $notif_stmt->close();
        
        $delete_success = "Practice note removed successfully!";
    } else {
        $delete_error = "Error removing note.";
    }
    
    $delete_note_stmt->close();
    $conn->close();
}

// Get all practice notes for this student
$notes = [];
$conn = new mysqli('localhost', 'root', '', 'book2drive');
$stmt = $conn->prepare("
    SELECT pn.id, pn.lesson_id, pn.lesson_date, pn.lesson_time, pn.note_content, i.name AS instructor_name
    FROM practice_notes pn
    LEFT JOIN instructor i ON pn.instructor_id = i.id
    WHERE pn.student_id = ? AND pn.note_content != ''
    ORDER BY pn.lesson_date DESC, pn.lesson_time DESC
");
$stmt->bind_param('i', $student_id);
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
    <title>Student Practice Notes</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <div class="background-wrapper">
        <main class="main-wrapper">
            <div class="subpage" id="student-notes-page">
                <div class="btn-container">
                    <button class="back-btn" onclick="window.location.href='student_page.php'">Back</button>
                    <h1 class="page-title">Practice Notes</h1>
                </div>

                <div class="content-container">
                    
                    <?php if (empty($notes)): ?>
                        <p class="empty-state">No practice notes available yet.</p>
                    <?php else: ?>
                        <?php foreach ($notes as $note): ?>
                            <div class="notes-section" id="note-section-<?php echo $note['id']; ?>">
                                <h3>Instructor: <span><?php echo htmlspecialchars($note['instructor_name']); ?></span></h3>
                                <h3>Date: <span><?php echo date('l, F d, Y', strtotime($note['lesson_date'])); ?></span></h3>
                                <h3>Time: <span><?php echo date('g:i A', strtotime($note['lesson_time'])); ?></span></h3>
                                <label>Note:</label>
                                <div class="note-display">
                                    <?php echo nl2br(htmlspecialchars($note['note_content'])); ?>
                                </div>
                                
                                <form method="POST" class="notes-form" onsubmit="hideNoteSection(<?php echo $note['id']; ?>)">
                                    <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                                    <input type="hidden" name="lesson_id" value="<?php echo $note['lesson_id']; ?>">
                                    <div class="notes-actions">
                                        <button type="submit" name="delete_note" class="delete-btn">Delete</button>
                                        <?php if ($deleted_note_id == $note['id'] && $delete_success): ?>
                                            <span class="success-message">✓ <?php echo htmlspecialchars($delete_success); ?></span>
                                        <?php endif; ?>
                                        <?php if ($deleted_note_id == $note['id'] && $delete_error): ?>
                                            <span class="error-message">✗ <?php echo htmlspecialchars($delete_error); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        </main>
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
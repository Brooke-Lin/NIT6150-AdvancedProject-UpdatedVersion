<?php

session_start();
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}

// Get user info
$user_email = $_SESSION['email'];
$conn_users = new mysqli('localhost', 'root', '', 'users_db');
$stmt = $conn_users->prepare("SELECT id, role FROM users WHERE email = ?");
$stmt->bind_param('s', $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_id = $user['id'];
$role = $user['role'];
$stmt->close();
$conn_users->close();

// Handle marking notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $notification_id = $_POST['notification_id'];
    $conn_test = new mysqli('localhost', 'root', '', 'book2drive');
    $update_stmt = $conn_test->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
    $update_stmt->bind_param('ii', $notification_id, $user_id);
    $update_stmt->execute();
    $update_stmt->close();
    $conn_test->close();
}

// Handle deleting notification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_notification'])) {
    $notification_id = $_POST['notification_id'];
    $conn_test = new mysqli('localhost', 'root', '', 'book2drive');
    $delete_stmt = $conn_test->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
    $delete_stmt->bind_param('ii', $notification_id, $user_id);
    $delete_stmt->execute();
    $delete_stmt->close();
    $conn_test->close();
}

// Get all notifications for this user
$notifications = [];
$conn_test = new mysqli('localhost', 'root', '', 'book2drive');
$notif_stmt = $conn_test->prepare("SELECT id, message, type, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notif_stmt->bind_param('i', $user_id);
$notif_stmt->execute();
$notif_result = $notif_stmt->get_result();
while ($row = $notif_result->fetch_assoc()) {
    $notifications[] = $row;
}
$notif_stmt->close();
$conn_test->close();

// Count unread notifications
$unread_count = 0;
foreach ($notifications as $notif) {
    if ($notif['is_read'] == 0) {
        $unread_count++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <div class="background-wrapper">
        <main class="main-wrapper">

            <div class="subpage" id="my-profile-page">
                <div class="btn-container">
                    <button class="back-btn" onclick="window.location.href='<?php echo ($role === 'Instructor') ? 'instructor_page.php' : 'student_page.php'; ?>'">Back</button>
                    <h1 class="page-title">Notifications</h1>
                </div>

                <div class="content-container">
                    <?php if (empty($notifications)): ?>
                        <p style="text-align: center; margin-top: 20px; color: white;">You have no notifications yet.</p>
                    <?php else: ?>
                        <?php foreach ($notifications as $notif): ?>
                            <div class="notification-item" id="notif-<?php echo $notif['id']; ?>" style="background: <?php echo $notif['is_read'] ? 'rgba(255, 255, 255, 0.1)' : 'rgba(76, 175, 80, 0.2)'; ?>; border: 2px solid <?php echo $notif['is_read'] ? '#ddd' : '#4CAF50'; ?>; padding: 15px; margin-bottom: 15px; border-radius: 8px; position: relative; width: 100%; max-width: 800px; margin-left: auto; margin-right: auto; box-sizing: border-box;">
                                <!-- Message Section -->
                                <div style="margin-bottom: 15px;">
                                    <?php if ($notif['is_read'] == 0): ?>
                                        <span style="display: inline-block; width: 10px; height: 10px; background: #4CAF50; border-radius: 50%; margin-right: 10px;"></span>
                                    <?php endif; ?>
                                    <span style="color: white; font-size: 16px;"><?php echo htmlspecialchars($notif['message']); ?></span>
                                    <br>
                                    <small style="color: #aaa; margin-left: <?php echo $notif['is_read'] == 0 ? '20px' : '0'; ?>;">
                                        <?php 
                                        $time_diff = time() - strtotime($notif['created_at']);
                                        if ($time_diff < 60) {
                                            echo 'Just now';
                                        } elseif ($time_diff < 3600) {
                                            echo floor($time_diff / 60) . ' minutes ago';
                                        } elseif ($time_diff < 86400) {
                                            echo floor($time_diff / 3600) . ' hours ago';
                                        } else {
                                            echo date('M d, Y g:i A', strtotime($notif['created_at']));
                                        }
                                        ?>
                                    </small>
                                </div>
                                <!-- Button Section -->
                                <div style="display: flex; gap: 10px; justify-content: flex-end; padding-top: 10px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                                    <?php if ($notif['is_read'] == 0): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>">
                                            <button type="submit" name="mark_read" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;">Mark Read</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this notification?');">
                                        <input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>">
                                        <button type="submit" name="delete_notification" style="background: #f44336; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
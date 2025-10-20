<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone_number = trim($_POST['phone_number']);
    $date_of_birth = trim($_POST['date_of_birth']);
    $license_type = trim($_POST['license_type']);
    // Only allow updating these fields for now
    $stmt = $conn->prepare("UPDATE users SET full_name=?, phone_number=?, date_of_birth=?, license_type=? WHERE id=?");
    $stmt->bind_param('ssssi', $full_name, $phone_number, $date_of_birth, $license_type, $user_id);
    if ($stmt->execute()) {
        // Add notification for profile update
    $conn_test = new mysqli('localhost', 'root', '', 'book2drive');
        $notification_message = "Your profile has been updated successfully.";
        $notif_stmt = $conn_test->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'profile_update')");
        $notif_stmt->bind_param('is', $user_id, $notification_message);
        $notif_stmt->execute();
        $notif_stmt->close();
        $conn_test->close();
        
        $success = 'Profile updated successfully!';
        $_SESSION['name'] = $full_name;
    } else {
        $error = 'Update failed: ' . $conn->error;
    }
    $stmt->close();
}

// Fetch user info
$stmt = $conn->prepare("SELECT full_name, email, phone_number, date_of_birth, license_type, role FROM users WHERE id=?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $phone_number, $date_of_birth, $license_type, $role);
$stmt->fetch();
$stmt->close();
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
                    <h1 class="page-title">My Profile</h1>
                </div>

                <div class="content-container">
                    <form method="post" class="form-box">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                        <label>Phone Number</label>
                        <input type="text" name="phone_number" value="<?php echo htmlspecialchars($phone_number); ?>" required>
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($date_of_birth); ?>" required>
                        <label>Email (cannot change)</label>
                        <input type="email" value="<?php echo htmlspecialchars($email); ?>" disabled>
                        <label>License Type</label>
                        <select name="license_type" required>
                            <option value="">--Select License Type--</option>
                            <option value="L" <?php if($license_type=='L') echo 'selected'; ?>>L</option>
                            <option value="P1" <?php if($license_type=='P1') echo 'selected'; ?>>P1</option>
                            <option value="P2" <?php if($license_type=='P2') echo 'selected'; ?>>P2</option>
                            <option value="O" <?php if($license_type=='O') echo 'selected'; ?>>O</option>
                        </select>
                        <label>Role</label>
                        <input type="text" value="<?php echo htmlspecialchars($role); ?>" disabled>
                        <?php if ($success): ?>
                            <p class="success-message"><?php echo htmlspecialchars($success); ?></p>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
                        <?php endif; ?>
                        <button type="submit" class="update-btn">Update Profile</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script>
        // Auto-hide success and error messages after 5 seconds
        window.addEventListener('DOMContentLoaded', function() {
            const messages = document.querySelectorAll('.success-message, .error-message');
            messages.forEach(function(message) {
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

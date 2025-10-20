<?php
//START A SESSION:
session_start();
//Start a session so you can use $_SESSION
//Start remembering information about this user across pages



//GET ERROR MESSAGES FROM THE SESSION:
$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
//$_SESSION['key'] = 'value'; store message like "Invalid email or password!" 
//The ?? '' means if there's no error message saved, just use an empty string instead



//REMEMBER WHICH FORM SHOULD BE SHOWN:
$activeForm = $_SESSION['active_form'] ?? 'login';
//checks which form to show (login or register)
//If the user tried to log in, $_SESSION['active_form'] might be 'login'
//If not set, it defaults to 'login'



//CLEAR THE SESSION:
session_unset();
//Clear all session variables (like error messages)
//So, after showing the error message once, it disappears when the page refreshes again



//FUNCTION TO SHOW AN ERROR:
function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}
//If $error has some text inside it,
//return <p class='error-message'>$error</p>
//Otherwise, return an empty string



//FUNCTION TO SET THE "ACTIVE" FORM:
function isActiveForm($formName, $activeForm){
    return $formName === $activeForm ? 'active' : '';
}
//It takes two input (called parameters): $formName(e.g, login or register) and $activeForm(e.g, login)
//This is the shortcut for if/else: ? 'active' : ''
//It means: if $formName === $activeForm is true -> return 'active'
//If it's false -> return '' (nothing)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <div class="background-wrapper">
        <main class="main-wrapper">

            <div class="form-container <?=isActiveForm('login', $activeForm); ?>" id="login-page">
                <form action="login_register.php" method="post">
                    <div class="logo">
                        <img src="Book2DriveLogo.jpg" alt="" width="250" height="250">
                    </div>

                    <div class="form-box">
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="password" placeholder="Password" required>

                        <?= showError($errors['login']); ?>

                        <button type="submit" name="login">Login</button>
                        <p>Don't have an account? <a href="#" onclick="showForm('register-page')">Register</a></p>
                    </div>

                    <div class="footer">
                        <span>Plan.Book.Drive</span>
                    </div>
                </form> 
            </div>

            <div class="form-container <?=isActiveForm('register', $activeForm); ?>" id="register-page">
                <form action="login_register.php" method="post">
                    <h1 class="register-title">Register</h1>

                    <div class="form-box">
                        <input type="text" name="name" placeholder="Full Name" required>
                        <input type="number" name="number" placeholder="Phone Number" required>
                        <input type="date" name="date" placeholder="Date of Birth" required>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="password" placeholder="Password" required>
                        <select name="license_type">
                            <option value="">--Select License Type--</option>
                            <option value="L">L</option>
                            <option value="P1">P1</option>
                            <option value="P2">P2</option>
                            <option value="O">O</option>
                        </select>
                        <select name="role">
                            <option value="">--Select Role--</option>
                            <option value="Student">Student</option>
                            <option value="Instructor">Instructor</option>
                        </select>

                        <?= showError($errors['register']); ?>

                        <button type="submit" name="register">Register</button>
                        <p>Already have an account? <a href="#" onclick="showForm('login-page')">Back to Login</a></p>
                    </div>
                </form>
            </div>

        </main>
    </div>

    <script>
        //Login and Create Account Page
        // It hides all elements with the class "form-container" by removing the "active" class. Then, it shows the specified form by adding the "active" class to the element with the given id.
        function showForm(formId) {
            document.querySelectorAll(".form-container").forEach(form => form.classList.remove("active"));
            document.getElementById(formId).classList.add("active");
        }

        // Auto-hide error messages after 5 seconds
        window.addEventListener('DOMContentLoaded', function() {
            const errorMessages = document.querySelectorAll('.error-message');
            errorMessages.forEach(function(message) {
                if (message.textContent.trim() !== '') {
                    setTimeout(function() {
                        message.style.transition = 'opacity 0.5s ease-out';
                        message.style.opacity = '0';
                        setTimeout(function() {
                            message.style.display = 'none';
                        }, 500);
                    }, 5000);
                }
            });
        });
    </script>
</body>
</html>
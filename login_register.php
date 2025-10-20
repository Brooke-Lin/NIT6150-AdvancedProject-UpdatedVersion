<?php

//START THE SESSION:
session_start();
// Starts a session to store user info and error messages



//INCLUDE THE DATABASE CONFIGURATION:
require_once 'config.php';
// Includes the database connection settings



//HANDLE REGISTRATION FORM:
if (isset($_POST['register'])){
//isset() is a PHP function that checks if a variable exists and is not null
//Check if the form with a button named "register" was submitted
    
    //COLLECT REGISTRATION FORM DATA:
    $full_name = $_POST['name'];
    $phone_number = $_POST['number'];
    $date_of_birth = $_POST['date'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // Gets form data and encrypts the password
    $license_type = isset($_POST['license_type']) ? $_POST['license_type'] : '';
    $role = $_POST['role'];
    // Gets license type and role from the form

    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    // This runs a SQL query to look for a row in the users tables that has the same email
    
    if ($checkEmail->num_rows > 0){
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
        // If email exists, set error message and show register form again
    } else{
        $sql = "INSERT INTO users (full_name, phone_number, date_of_birth, email, password, license_type, role) VALUES ('$full_name', '$phone_number', '$date_of_birth', '$email', '$password', '$license_type', '$role')";
        if (!$conn->query($sql)) {
            $_SESSION['register_error'] = 'Registration failed: ' . $conn->error;
            $_SESSION['active_form'] = 'register';
            header("Location: index.php");
            exit();
            // If registration fails, set error and go back
        }
    }

    header("Location: index.php");
    exit();
    // After registration, go back to home page
}

if (isset($_POST['login'])){
    // Checks if the Login button was clicked
    $email = $_POST['email'];
    $password = $_POST['password'];
    // Gets email and password from the form

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    // Looks for a user with this email
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])){
            // If password matches, log the user in
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] === 'Instructor'){
                header("Location: instructor_page.php");
            } else {
                header("Location: student_page.php");
            }
            exit();
            // Redirects to the correct page based on user role
        } else {
            // Password is incorrect
            $_SESSION['login_error'] = 'Invalid email or password!';
            $_SESSION['active_form'] = 'login';
        }
    } else {
        // Email not found
        $_SESSION['login_error'] = 'Invalid email or password!';
        $_SESSION['active_form'] = 'login';
    }
    
    header("Location: index.php");
    exit();
    // If login fails, go back to login page with error
}
?>
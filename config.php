<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "users_db";
//stores database login info

$conn = new mysqli($host, $user, $password, $database);
//creates a connection to MySQL database using the info above

if ($conn->connect_error){
    die("Connection failed: ". $conn->connect_error);
}
//checks if connection failed. If yes, stop everything and show error message

?>
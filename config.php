<?php

// InfinityFree Database Credentials
// Note: On InfinityFree, all tables are in ONE database
$host = "sql104.infinityfree.com";
$user = "if0_40211562";
$password = "";
$database = "if0_40211562_book2drive";
//stores database login info

$conn = new mysqli($host, $user, $password, $database);
//creates a connection to MySQL database using the info above

if ($conn->connect_error){
    die("Connection failed: ". $conn->connect_error);
}
//checks if connection failed. If yes, stop everything and show error message

?>
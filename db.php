<?php
// Database configuration details
$host = "localhost";
$user = "root";
$password = "";
$database = "booktable";

// Create the database connection
$conn = mysqli_connect($host, $user, $password, $database);

// Optional connection test (uncomment if you want to debug)
// if (!$conn) {
//     echo("Connection failed: " . mysqli_connect_error());
// } else {
//     echo("Connection successful");
// }
?>
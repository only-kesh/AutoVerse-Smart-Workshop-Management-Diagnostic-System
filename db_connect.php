<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "autoverse_db";

// Create database connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection is successful
if (!$conn) {
    // If connection fails, stop the script and display the error
    die("Connection failed: " . mysqli_connect_error());
}

// If successful, display a success message
echo "Database Connected Successfully!"; 
?>
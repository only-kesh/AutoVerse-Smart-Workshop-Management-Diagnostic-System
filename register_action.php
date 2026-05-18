<?php
// Include the database connection file
include 'db_connect.php'; 

// Check if the form is submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get data from the form fields
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    
    // Encrypt the password for security (Hashing)
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // SQL query to insert user data into the 'users' table
    $sql = "INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$pass')";

    // Execute the query and check if it was successful
    if (mysqli_query($conn, $sql)) {
        echo "Registration successful! <a href='register.php'>Go Back</a>";
    } else {
        // Display an error message if the query fails
        echo "Error: " . mysqli_error($conn);
    }
}
?>
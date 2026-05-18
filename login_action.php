 <?php
// Start a new session or resume the existing one
session_start();

// Include the database connection file
include 'db_connect.php'; 

// Check if the form is submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize email input to prevent SQL Injection
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // SQL query to check if the user exists with the given email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    // If a matching record is found in the database
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Verify the entered password against the hashed password in the database
        if (password_verify($password, $user['password'])) {
            
            // Store user information in session variables for global access
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            
            // If successful, redirect the user to the dashboard page
            header("Location: dashboard.php");
            exit();
        } else {
            // Display an alert message if the password is wrong
            echo "<script>alert('Invalid Password!'); window.history.back();</script>";
        }
    } else {
        // Display an alert message if no account matches the email
        echo "<script>alert('No account found with this email!'); window.history.back();</script>";
    }
}
?>
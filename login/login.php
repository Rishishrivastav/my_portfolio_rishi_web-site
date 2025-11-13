<?php
// Include the database connection file (db_connection.php)
require '../connection.php';

// Retrieve form data
$email = $_POST['email'];
$password = $_POST['password'];

// Validate user credentials (you should hash passwords in production)
$sql = "SELECT * FROM client WHERE email = '$email' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // User found, redirect to dashboard or welcome page
    header("Location: dashboard.php");
    exit;
} else {
    // Invalid credentials, show an error message
    echo "Invalid username or password.";
}

// Close the connection
$conn->close();
?>

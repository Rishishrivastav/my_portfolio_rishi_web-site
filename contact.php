<?php
// Include the connection file
require 'connection.php';

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];
// Your SQL query
$sql = "INSERT INTO contact (name, email, subject, message)
        VALUES ('$name', '$email', '$subject','$message')";

if ($conn->query($sql) === TRUE) {
    echo "Message has been sent";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the connection
$conn->close();
?>

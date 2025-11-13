<?php
// Include the connection file
require 'connection.php';

// Retrieve form data
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$sub = $_POST['subject'];
$password = $_POST['password'];
// ... other form fields
$favsub = implode(',',$sub);
// Your SQL query (adjust table name and columns)
$sql = "INSERT INTO client (name, age, gender, address,favsub,password)
        VALUES ('$name', '$age', '$gender', '$address',$favsub,$password)";

if ($conn->query($sql) === TRUE) {
    echo "Successfully registered";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the connection
$conn->close();
?>

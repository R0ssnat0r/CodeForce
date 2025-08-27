<?php
// Database configuration for port 3307
$host = 'localhost';  
$dbname = 'login_system';
$username = 'root';
$password = '';  

// Connect to database
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into database
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql)) {
        echo "Registration successful!";
    } else {
        if ($conn->errno == 1062) { // Duplicate email error
            echo "Email already exists!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

$conn->close();
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "ramana";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $message = $_POST['message'];
    
    // File Upload Handling
    $resume = $_FILES['resume']['name'];
    $resume_tmp = $_FILES['resume']['tmp_name'];
    $resume_folder = "uploads/" . basename($resume);
    move_uploaded_file($resume_tmp, $resume_folder);

    // Insert into database
    $sql = "INSERT INTO staff_applications (name, email, phone, position, resume, message) 
            VALUES ('$name', '$email', '$phone', '$position', '$resume_folder', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Application submitted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
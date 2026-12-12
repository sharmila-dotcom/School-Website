<?php
// process_application.php

$servername = "localhost"; // or 127.0.0.1
$username = "root";
$password = ""; // No password
$dbname = "ramana";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname = $_POST['fullname'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$grade = $_POST['grade'];
$fathername = $_POST['fathername'];
$mothername = $_POST['mothername'];

// File uploads handling
$tc_target_dir = "uploads/"; // Create an "uploads" folder in the same directory as this script.
$marks_target_dir = "uploads/";
$birth_target_dir = "uploads/";

$tc_file_name = basename($_FILES["tc"]["name"]);
$marks_file_name = basename($_FILES["marks"]["name"]);
$birth_file_name = basename($_FILES["birth"]["name"]);

$tc_target_file = $tc_target_dir . $tc_file_name;
$marks_target_file = $marks_target_dir . $marks_file_name;
$birth_target_file = $birth_target_dir . $birth_file_name;

$tc_uploadOk = 1;
$marks_uploadOk = 1;
$birth_uploadOk = 1;

// Check if files were actually uploaded
if ($tc_file_name != "") {
    $tc_uploadOk = move_uploaded_file($_FILES["tc"]["tmp_name"], $tc_target_file);
} else {
    $tc_target_file = ""; // Or a default value if no file
}
if ($marks_file_name != "") {
    $marks_uploadOk = move_uploaded_file($_FILES["marks"]["tmp_name"], $marks_target_file);
} else {
    $marks_target_file = ""; // Or a default value if no file
}
if ($birth_file_name != "") {
    $birth_uploadOk = move_uploaded_file($_FILES["birth"]["tmp_name"], $birth_target_file);
} else {
    $birth_target_file = ""; // Or a default value if no file
}

// SQL query to insert data
$sql = "INSERT INTO students (fullname, dob, gender, address, phone, email, grade, fathername, mothername, tc_path, marks_path, birth_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare and bind
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssisssss", $fullname, $dob, $gender, $address, $phone, $email, $grade, $fathername, $mothername, $tc_target_file, $marks_target_file, $birth_target_file);

if ($stmt->execute()) {
    echo '<!DOCTYPE html>';
    echo '<html>';
    echo '<head>';
    echo '<title>Form Submitted</title>';
    echo '<style>';
    echo 'body { font-family: sans-serif; text-align: center; padding: 50px; background-color: #f4f4f4; }';
    echo '.success-message { color: green; font-size: 24px; margin-bottom: 20px; }';
    echo 'button { background-color: #4CAF50; border: none; color: white; padding: 15px 32px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; border-radius: 5px; cursor: pointer; }';
    echo 'button:hover { background-color: #3e8e41; }';
    echo '</style>';
    echo '</head>';
    echo '<body>';
    echo '<div class="success-message">Form submitted successfully.</div>';
    echo '<button onclick="location.href=\'project.html\'">Go to Homepage</button>';
    echo '</body>';
    echo '</html>';
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$stmt->close();
$conn->close();
?>
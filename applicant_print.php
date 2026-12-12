<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ramana";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM students"; // Assuming your table is named 'students'

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<style>";
    echo "body { font-family: Arial, sans-serif; background-color: #f4f4f4; }";
    echo ".student-record { border: 1px solid #ddd; padding: 20px; margin: 20px auto; width: 80%; background-color: white; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }";
    echo ".student-record h2 { margin-top: 0; }";
    echo ".student-record p { margin: 5px 0; }";
    echo ".student-record a { text-decoration: none; color: #007bff; }";
    echo ".student-record a:hover { text-decoration: underline; }";
    // Add styles for the logout button
    echo ".logout-button { 
            background-color: #4CAF50; /* Green color for logout */
            color: white;
            padding: 8px 16px; /* Reduced padding for smaller button */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
            margin: 20px auto; /* Center horizontally and add space */
            width: fit-content; /* Adjust width to content */
        }";
    echo ".logout-button:hover { background-color: #45a049; }"; // Darker green on hover
    echo "</style>";

    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<div class='student-record'>";

        echo "<h2>Student Details</h2>";
        echo "<p><strong>ID:</strong> " . $row["id"]. "</p>";
        echo "<p><strong>Full Name:</strong> " . $row["fullname"]. "</p>";
        echo "<p><strong>Date of Birth:</strong> " . $row["dob"]. "</p>";
        echo "<p><strong>Gender:</strong> " . $row["gender"]. "</p>";
        echo "<p><strong>Address:</strong> " . $row["address"]. "</p>";
        echo "<p><strong>Phone:</strong> " . $row["phone"]. "</p>";
        echo "<p><strong>Email:</strong> " . $row["email"]. "</p>";
        echo "<p><strong>Grade:</strong> " . $row["grade"]. "</p>";
        echo "<p><strong>Father Name:</strong> " . $row["fathername"]. "</p>";
        echo "<p><strong>Mother Name:</strong> " . $row["mothername"]. "</p>";

        // Displaying file paths (tc_path, marks_path, birth_path)
        if (!empty($row["tc_path"])) {
            if (file_exists($row["tc_path"])) {
                echo "<p><strong>Transfer Certificate:</strong> <a href='" . $row["tc_path"] . "' target='_blank'>View TC</a></p>";
            } else {
                echo "<p><strong>Transfer Certificate:</strong> File not found: " . htmlspecialchars($row["tc_path"]) . "</p>";
            }
        } else {
            echo "<p><strong>Transfer Certificate:</strong> Not available</p>";
        }

        if (!empty($row["marks_path"])) {
            if (file_exists($row["marks_path"])) {
                echo "<p><strong>Marks Sheet:</strong> <a href='" . $row["marks_path"] . "' target='_blank'>View Marks</a></p>";
            } else {
                echo "<p><strong>Marks Sheet:</strong> File not found: " . htmlspecialchars($row["marks_path"]) . "</p>";
            }
        } else {
            echo "<p><strong>Marks Sheet:</strong> Not available</p>";
        }

        if (!empty($row["birth_path"])) {
            if (file_exists($row["birth_path"])) {
                echo "<p><strong>Birth Certificate:</strong> <a href='" . $row["birth_path"] . "' target='_blank'>View Birth Certificate</a></p>";
            } else {
                echo "<p><strong>Birth Certificate:</strong> File not found: " . htmlspecialchars($row["birth_path"]) . "</p>";
            }
        } else {
            echo "<p><strong>Birth Certificate:</strong> Not available</p>";
        }

        echo "</div>";
    }

    // Add the logout button after displaying all student details
    echo "<a href='project.html' class='logout-button'>Logout</a>"; 

} else {
    echo "<p style='text-align: center; margin-top: 50px;'>0 results</p>";
}

$conn->close();
?>
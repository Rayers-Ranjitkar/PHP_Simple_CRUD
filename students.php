<?php
include 'header.php';

//------------------- Reading student data --------------------

// Checking if file exists before reading it
if (!file_exists("student.txt")) {
    echo "<p>No students found!</p>";
} else {
    // Getting the content of the file
    $data = file_get_contents("student.txt"); // reading file
    $student = json_decode($data, true);       // converting JSON string to PHP array

    // Display student info
    echo "<h2>Student Info</h2>";
    echo "<p>Name: " . $student['name'] . "</p>";
    echo "<p>Email: " . $student['email'] . "</p>";

    echo "<p>Skills:</p>";
    echo "<ul>";
    foreach ($student['skills'] as $skill) { // looping through skills array
        echo "<li>" . $skill . "</li>";
    }
    echo "</ul>";
}

include 'footer.php'; 
?>

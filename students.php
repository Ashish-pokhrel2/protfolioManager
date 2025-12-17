<?php
require 'header.php';

echo "<h2>Student List</h2>";

if (!file_exists('students.txt')) {
    echo "<p>No student data found.</p>";
    require 'footer.php';
    exit;
}

$students = file('students.txt', FILE_IGNORE_NEW_LINES);

foreach ($students as $student) {

    // Split student data
    list($name, $email, $skills) = explode('|', $student);

    // Convert skills to array
    $skillsArray = explode(',', $skills);

    echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px'>";
    echo "<strong>Name:</strong> $name <br>";
    echo "<strong>Email:</strong> $email <br>";
    echo "<strong>Skills (Array):</strong>";

    echo "<pre>";
    print_r($skillsArray);
    echo "</pre>";

    echo "</div>";
}

require 'footer.php';
?>

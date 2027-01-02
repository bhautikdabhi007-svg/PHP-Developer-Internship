<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, indexed and associative arrays, if/else, switch, loops and functions. Build a marks-to-grade calculator. Submit: the repository link with a folder for Day 2.-->

<?php
// PHP Variables Example

// Variables are used to store information.
$name = "Bhautik";
$age = 19;
$course = "BCA";
$marks = 85;

// Display variable values.
echo "<h2>Student Information</h2>";

echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Course: " . $course . "<br>";
echo "Marks: " . $marks . "<br>";

// Display the data types of variables.
echo "<br><b>Data Types:</b><br>";

var_dump($name);
echo "<br>";

var_dump($age);
echo "<br>";

var_dump($marks);
?>
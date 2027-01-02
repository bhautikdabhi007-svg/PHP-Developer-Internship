<?php
// PHP Associative Array Example

// An associative array stores information
// using named keys instead of numeric positions.

$student = array(
    "name" => "Bhautik",
    "age" => 19,
    "course" => "BCA",
    "college" => "L.J.College of Computer Application"
);

echo "<h2>Associative Array</h2>";

// Display values using their keys.
echo "Name: " . $student["name"] . "<br>";
echo "Age: " . $student["age"] . "<br>";
echo "Course: " . $student["course"] . "<br>";
echo "College: " . $student["college"] . "<br>";

// Display all key-value pairs.
echo "<br><b>Complete Student Details:</b><br>";

foreach ($student as $key => $value) {
    echo ucfirst($key) . ": " . $value . "<br>";
    // ucfirst() capitalizes the first letter of the key.
}
?>
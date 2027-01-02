<?php
// PHP If-Else Example

// Store the student's marks.
$marks = 75;

echo "<h2>If-Else Example</h2>";

echo "Student Marks: " . $marks . "<br>";

// Check whether the student passed or failed.
if ($marks >= 35) {
    echo "Result: Pass";
} else {
    echo "Result: Fail";
}

// PHP If-Elseif-Else Example

// Store the student's marks.
$marks = 34;

echo "<h2>Elseif Example</h2>";

echo "Student Marks: " . $marks . "<br>";

// Check different conditions to decide the result.
if ($marks >= 90) {
    echo "Grade: A+";
} elseif ($marks >= 80) {
    echo "Grade: A";
} elseif ($marks >= 70) {
    echo "Grade: B";
} elseif ($marks >= 60) {
    echo "Grade: C";
} elseif ($marks >= 35) {
    echo "Grade: Pass";
} else {
    echo "Grade: Fail";
}
?>
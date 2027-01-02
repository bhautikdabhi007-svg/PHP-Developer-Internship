<?php
// PHP Marks to Grade Calculator
// This function accepts student marks
// and returns the appropriate grade.

function calculateGrade($marks) {

    // Check whether marks are within a valid range.
    if ($marks < 0 || $marks > 100) {
        return "Invalid Marks";
    }

    // Decide the grade based on student marks.
    if ($marks >= 90) {
        return "A+";
    } elseif ($marks >= 80) {
        return "A";
    } elseif ($marks >= 70) {
        return "B";
    } elseif ($marks >= 60) {
        return "C";
    } elseif ($marks >= 50) {
        return "D";
    } elseif ($marks >= 35) {
        return "Pass";
    } else {
        return "Fail";
    }
}

// Test the function with different marks.
$testMarks = [95, 85, 75, 65, 55, 40, 25];

// Display the calculator heading.
echo "<h2>Student Marks Grade Calculator</h2>";
echo "<table border='1' cellpadding='10'>";

// Display table headings.
echo "<tr>";
echo "<th>Student Marks</th>";
echo "<th>Grade</th>";
echo "</tr>";

// Calculate and display each student's grade.
foreach ($testMarks as $marks) {
    $grade = calculateGrade($marks);
    echo "<tr>";
    echo "<td>" . $marks . "</td>";
    echo "<td>" . $grade . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
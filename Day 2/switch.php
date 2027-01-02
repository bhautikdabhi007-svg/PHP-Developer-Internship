<?php
// PHP Switch Statement Examples

echo "<h2>Switch Statement</h2>";

// Example 1: Display the day of the week.
$day = 3;
echo "<b>Example 1: Days of the Week</b><br>";
switch ($day) {
    case 1:
        echo "Monday";
        break;
    case 2:
        echo "Tuesday";
        break;
    case 3:
        echo "Wednesday";
        break;
    case 4:
        echo "Thursday";
        break;
    case 5:
        echo "Friday";
        break;
    default:
        echo "Invalid Day";
}
echo "<br><br>";

// Example 2: Check the selected course.
$course = "PHP";
echo "<b>Example 2: Course Selection</b><br>";
switch ($course) {
    case "PHP":
        echo "You selected PHP Development.";
        break;
    case "Python":
        echo "You selected Python Programming.";
        break;
    case "Java":
        echo "You selected Java Programming.";
        break;
    default:
        echo "Course not available.";
}
?>
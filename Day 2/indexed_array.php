<?php
// PHP Indexed Array Example

// An indexed array stores multiple values
// using numeric positions starting from zero.

$subjects = array(
    "PHP",
    "Python",
    "HTML",
    "CSS",
    "JavaScript"
);

echo "<h2>Indexed Array</h2>";

// Display individual array values.
echo "First Subject: " . $subjects[0] . "<br>";
echo "Second Subject: " . $subjects[1] . "<br>";

// Display all subjects using foreach.
echo "<br><b>All Subjects:</b><br>";

foreach ($subjects as $subject) {
    echo $subject . "<br>";
}

// Count the total number of subjects.
echo "<br>Total Subjects: " . count($subjects);
?>


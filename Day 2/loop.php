<?php
// PHP Loops Example

echo "<h2>PHP Loop Examples</h2>";

// Example 1: For loop.
// A for loop repeats code a fixed number of times.

echo "<b>For Loop:</b><br>";

for ($i = 1; $i <= 5; $i++) {
    echo "Number: " . $i . "<br>";
}

// Example 2: While loop.
// A while loop runs while its condition is true.

echo "<br><b>While Loop:</b><br>";

$count = 1;
while ($count <= 5) {
    echo "Count: " . $count . "<br>";
    $count++;
}

// Example 3: Do-While loop.
// This loop executes at least once.

echo "<br><b>Do-While Loop:</b><br>";

$number = 1;
do {
    echo "Number: " . $number . "<br>";
    $number++;
} while ($number <= 5);

// Example 4: Foreach loop.
// It is used to access each array value.

echo "<br><b>Foreach Loop:</b><br>";

$subjects = ["PHP", "Python", "HTML"];
foreach ($subjects as $subject) {
    echo $subject . "<br>";
}
?>
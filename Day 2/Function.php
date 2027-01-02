<?php
// PHP Functions Example
// A function is a reusable block of code.
// Create a function to display a welcome message.
function welcomeMessage($name) {
    return "Welcome, " . $name . "!";
}

// Create a function to add two numbers.
function addNumbers($a, $b) {
    return $a + $b;
}

// Call the functions and display their results.
echo "<h2>PHP Functions</h2>";
echo welcomeMessage("Bhautik") . "<br>";
$result = addNumbers(20, 30);
echo "Addition Result: " . $result . "<br>";
?>
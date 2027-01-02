<?php
// PHP Strings Example

// A string stores text information.
$firstName = "Bhautik";
$lastName = "Dabhi";

// Combine two strings using concatenation.
$fullName = $firstName . " " . $lastName;

echo "<h2>String Example</h2>";

echo "First Name: " . $firstName . "<br>";
echo "Last Name: " . $lastName . "<br>";
echo "Full Name: " . $fullName . "<br>";

// Display a message using a variable.
$message = "Welcome to PHP Programming!";

echo "<br>" . $message . "<br>";

// PHP String Functions Example

$text = "Welcome to PHP Programming";
echo "<h2>PHP String Functions</h2>";

// strlen() counts the number of characters.
echo "String Length: " . strlen($text) . "<br>";

// strtoupper() converts text to uppercase.
echo "Uppercase: " . strtoupper($text) . "<br>";

// strtolower() converts text to lowercase.
echo "Lowercase: " . strtolower($text) . "<br>";

// str_word_count() counts the words.
echo "Word Count: " . str_word_count($text) . "<br>";

// strrev() reverses the string.
echo "Reversed String: " . strrev($text) . "<br>";

// str_replace() replaces a word.
$newText = str_replace("PHP", "Web", $text);
echo "Replaced String: " . $newText . "<br>";

// trim() removes extra spaces from both sides.
$sample = "  Hello PHP  ";
echo "Trimmed String: " . trim($sample) . "<br>";
?>
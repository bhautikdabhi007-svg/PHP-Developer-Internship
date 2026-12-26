<?php
session_start(); // Start the session to store student details 

// Retrieve form data from POST request
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Initialize error flag
$error = 0;

// Validate input fields
// Check if any field is empty 
if (empty($name) || empty($email) || empty($phone)) {

    echo "<h2>Validation Error</h2>";
    echo "Please fill all fields.<br>";
    echo "Registration failed due to invalid input.";
    $error = 1;
}

// Validate name to contain only alphabets and spaces
// Remove spaces from name and check if it contains only alphabets
//ctype_alpha(str_replace(" ", "", $name)) checks if the name contains only alphabetic characters after removing spaces. If it returns false, it means the name contains invalid characters (like numbers or special symbols), and an error message is displayed.
if (ctype_alpha(str_replace(" ", "", $name)) == false) {

    echo "<h2>Validation Error</h2>";
    echo "Only alphabets are allowed in name.<br>";
    $error = 1;
}

// Validate email format
// Check if email contains '@' and '.' and is in a valid format
if (
    strpos($email, "@") === false ||
    strpos($email, ".") === false ||
    strpos($email, "@") == 0 ||
    strrpos($email, ".") < strpos($email, "@") + 2 ||
    strrpos($email, ".") == strlen($email) - 1
) {
    echo "<h2>Validation Error</h2>";
    echo "Please enter valid email.<br>";
    echo "Registration failed due to invalid input.";
    $error = 1;
}

// Validate phone number to be exactly 10 digits and numeric
// Check if phone number is exactly 10 digits and numeric
// strlen($phone) != 10 checks if the phone number has exactly 10 digits
// is_numeric($phone) == false checks if the phone number contains only numeric characters
if (strlen($phone) != 10 || is_numeric($phone) == false) {

    echo "Enter valid 10 digit phone.<br>";
    $error = 1;
}

// If no validation errors, store student details in session and display success message
// If there are no validation errors, store the student details in session variables and display a success message along with the entered details. This allows the user to see that their registration was successful and confirms the information they provided.

if ($error == 0) {

    $_SESSION['student_name'] = $name;
    $_SESSION['student_email'] = $email;
    $_SESSION['student_phone'] = $phone;

    echo "<h2>Registration Successful!</h2>";
// Display the entered student details
// Display the entered student details using htmlspecialchars to prevent XSS attacks by escaping special characters in the output.
// htmlspecialchars() is used to convert special characters to HTML entities, preventing malicious code from being executed in the browser.
    echo "Name: " . htmlspecialchars($name);
    echo "<br>Email: " . htmlspecialchars($email);
    echo "<br>Phone: " . htmlspecialchars($phone);
}

// Provide a link to go back to the registration form
echo "<br><br><a href='validation.html'>Back to Registration</a>";
?>
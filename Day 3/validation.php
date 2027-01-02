<?php
session_start();
// Student Registration Validation
// This file checks the information submitted by the user.

// Initialize variables.
$name = "";
$email = "";
$phone = "";
$password = "";

$errors = [];

// Check whether the form was submitted using POST.
// $_SERVER["REQUEST_METHOD"] is a superglobal variable that returns the request method used to access the page (e.g., GET, POST).
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and clean submitted form values.
    // trim() removes whitespace from the beginning and end of a string.
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    // 1. Validate student name.
    if ($name === "") {
        $errors["name"] = "Please enter your name";
    } 
    // Use preg_match() to ensure the name contains only letters and spaces.
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $errors["name"] = "Name must contain letters only";
    }

    // 2. Validate email address.
    if ($email === "") {
        $errors["email"] = "Please enter your email";
    } 
    // Use filter_var() with FILTER_VALIDATE_EMAIL to ensure a valid email address.
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address";
    }

    // 3. Validate phone number.
    if ($phone === "") {
        $errors["phone"] = "Please enter your phone number";
    } 
    // Use ctype_digit() to ensure the phone number contains only digits.
    elseif (!ctype_digit($phone) || strlen($phone) != 10) {
        $errors["phone"] = "Phone number must contain exactly 10 digits";
    }

    // 4. Validate password.
    if ($password === "") {
        $errors["password"] = "Please enter your password";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password must contain at least 8 characters";
    }

    // Display success only when there are no validation errors.
    if (empty($errors)) {
        $success = true;
    } else {
        $success = false;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Validation</title>
</head>
<body>

    <h2>Registration Result</h2>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>

        <?php if ($success): ?>
            
            <!-- Store the registered student information in the session for later retrieval.-->
            <!-- $_SESSION is a superglobal array that allows you to store data across multiple pages. -->
            <?php $_SESSION ["student"] = ["name" => $name,"email" => $email,"phone" => $phone]; ?>

            <h3>Registration Successful!</h3>
            <p>Name: <?php echo htmlspecialchars($name); ?></p>
            <p>Email: <?php echo htmlspecialchars($email); ?></p>
            <p>Phone: <?php echo htmlspecialchars($phone); ?></p>
        <?php else: ?>

            <h3>Registration Failed</h3>
            <p>Please correct the following errors:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

    <?php else: ?>
        <p>Please submit the registration form first.</p>
    <?php endif; ?>
    <br>
    <a href="registration.php">Back to Registration</a>
</body>
</html>
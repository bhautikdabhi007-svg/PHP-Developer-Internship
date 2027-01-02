<?php
// Registration Form
// This page collects student information.

$name = "";
$email = "";
$phone = "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <!-- Send form data to validation.php using POST -->
    <form action="validation.php" method="POST">

        <label>Student Name:</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Phone Number:</label><br>
        <input type="number" name="phone"
               maxlength="10" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Register</button>
    </form><br>
    <a href="search.php">Search Student</a>
</body>
</html>
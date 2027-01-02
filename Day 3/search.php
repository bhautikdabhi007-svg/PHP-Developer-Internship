<?php
// Search Form
// This page allows users to search for a registered student by name.
session_start();

$search = "";
$message = "";
$student = null;

// $_GET is a superglobal variable that contains data sent via the URL query string (e.g., ?search=John).
if (isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    if ($search === "") {
        $message = "Please enter a name";
    } 
    elseif (isset($_SESSION["student"])) {

        $registeredStudent = $_SESSION["student"];

        // Use strcasecmp() to perform a case-insensitive comparison of the registered student's name and the search query.
        // strcasecmp() returns 0 if the two strings are equal, ignoring case differences.
        if (strcasecmp($registeredStudent["name"], $search) === 0) {
            $student = $registeredStudent;
            $message = "Student Found!";
        } 
        else {
            $message = "Student Not Found";
        }

    } else {

        $message = "No student registered yet";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Search</title>
</head>
<body>
    <h2>Student Search Form</h2>
    <form method="GET">
        <label>Enter Student Name:</label><br>
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>">

    <button type="submit">Search</button>
    </form>

    <h3><?php echo htmlspecialchars($message); ?></h3>

    <?php if ($student !== null): ?>
    <h3>Student Details</h3>
    <p>Name: <?php echo htmlspecialchars($student["name"]); ?></p>
    <p>Email: <?php echo htmlspecialchars($student["email"]); ?></p>
    <p>Phone: <?php echo htmlspecialchars($student["phone"]); ?></p>
    <?php endif; ?><br>

    <a href="registration.php">Back to Registration</a>
</body>
</html>

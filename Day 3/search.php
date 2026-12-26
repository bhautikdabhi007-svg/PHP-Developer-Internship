<?php
    session_start();// Start the session to store student details
?>

// Check if the form is submitted via GET method
<h2>Student Search Form</h2>

// Display the search form for student name
// The form uses the GET method to submit the search query to the same page (search.php). It includes an input field for the student name and a submit button. The 'required' attribute ensures that the user cannot submit the form without entering a name.
<form action="search.php" method="GET">

    Enter Student Name:
    <input type="text" name="search" required>

    <input type="submit" value="Search">

</form>

<?php
        // Retrieve the search query from the GET request. The null coalescing operator (??) is used to provide a default value of an empty string if the 'search' parameter is not set in the GET request. This prevents potential undefined index errors when accessing $_GET['search'].
        $search = $_GET["search"]??"";
        if (empty($search)) {
            echo "<br>Please enter a name to search.";
        }
    
    $search = ($_GET["search"])??"";
   // Check if the search query is empty and display a message if it is. This ensures that the user is prompted to enter a name before performing the search.
   //strtolower($search) == strtolower($_SESSION['student_name']) is used to perform a case-insensitive comparison between the search query and the stored student name in the session. This allows for more flexible searching, as it ignores differences in letter casing (e.g., "Bhautik" and "Bhautik" would be considered equal).
    if (
        isset($_SESSION['student_name']) &&
        strtolower($search) == strtolower($_SESSION['student_name'])
    ) {
        echo "<h3>Student Details Found!</h3>";

        echo "Name: " . htmlspecialchars($_SESSION['student_name']);
        echo "<br>Email: " . htmlspecialchars($_SESSION['student_email']);
        echo "<br>Phone: " . htmlspecialchars($_SESSION['student_phone']);

    }
// If the search query does not match the stored student name, display a message indicating that the student was not found. This provides feedback to the user about the search result.
    else {
        echo "<br>Student Not Found!";
    }
?>

<br><br>
// Provide a link to go back to the search form for convenience. This allows the user to easily return to the search page and perform another search if needed.
<a href="validation.html">Back to Registration</a>
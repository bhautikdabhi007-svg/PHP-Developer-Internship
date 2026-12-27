<?php
session_start();
// Start the session to access session variables
include 'header.php';
include 'nav.php';
?>

// Main container for the About Page content
<div class="container">

    <h2>About Page</h2>
// Display a welcome message if the user's name is already stored in the session
    <?php
    if (isset($_SESSION['username'])) {

        echo "<h3>Welcome " .
        htmlspecialchars($_SESSION['username']) . 
        "</h3>";

    } else {

        echo "<h3>Please enter your name on the Home Page.</h3>";
    }
    ?>

    <p>This page uses PHP cookie files and sessions.</p>

</div>
// Include the footer for consistent page layout
<?php include 'footer.php'; ?>
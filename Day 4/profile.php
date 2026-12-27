<?php
session_start();
// Start the session to access session variables
include 'header.php';
include 'nav.php';
?>
// Main container for the Profile Page content
<div class="container">

    <h2>User Profile</h2>

    <?php
    // Display the user's name if it is stored in the session
    if (isset($_SESSION['username'])) {

        echo "<h3>Your Name: " .
        htmlspecialchars($_SESSION['username']) .
        "</h3>";

    } else {

        echo "<p>No user name found.</p>";
    }
    ?>
    // Provide a logout link for the user to end their session
    <a href="logout.php">Logout</a>

</div>
// Include the footer for consistent page layout
<?php include 'footer.php'; ?>
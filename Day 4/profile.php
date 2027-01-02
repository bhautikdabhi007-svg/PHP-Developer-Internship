<!-- This is the User Profile page for the College Event Registration Portal.
It displays the user's name if they have entered it on the Home Page. -->

<?php
session_start();
// Start the session to access user data across pages
include 'header.php';
include 'nav.php';
?>

<div class="container">
    <h2>User Profile</h2>
    <?php
    if (isset($_SESSION['username'])) {
        echo "<h3>Your Name: " .
        htmlspecialchars($_SESSION['username']) .
        "</h3>";
    } else {
        echo "<p>No user name found.</p>";
    }
    ?>
    <!-- Logout link to allow the user to end their session -->
    <a href="logout.php">Logout</a>
</div>

<?php include 'footer.php'; ?>
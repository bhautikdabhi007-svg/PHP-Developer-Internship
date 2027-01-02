<!-- This is the About page for the College Event Registration Portal.
It displays a welcome message to the user if they have entered their name on the Home Page. -->
<?php
session_start();
// Start the session to access user data across pages
include 'header.php';
include 'nav.php';
?>

<div class="container">
    <h2>About Page</h2>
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

<?php include 'footer.php'; ?>
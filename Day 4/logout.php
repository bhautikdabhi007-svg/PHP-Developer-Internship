<!-- This PHP script handles user logout for the College Event Registration Portal.
     It clears the session data and redirects the user to the Home Page. -->

<?php
// Start the session to access session variables
session_start();
// Clear all session variables
session_unset();
// Destroy the session to log the user out
session_destroy();
// Redirect the user to the Home Page after logout
header("Location: index.php");
exit();
?>
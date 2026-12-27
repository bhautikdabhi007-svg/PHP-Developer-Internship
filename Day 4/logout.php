<?php
// logout.php
session_start();// Start the session to access session variables

session_unset();// Unset all session variables

session_destroy();// Destroy the session to log the user out

header("Location: index.php");// Redirect the user to the index.php page after logging out
exit();

?>
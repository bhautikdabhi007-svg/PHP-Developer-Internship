<?php

// Check if the theme parameter is set in the URL
if (isset($_GET['theme'])) {

    $theme = $_GET['theme'];
// Validate the theme value to ensure it's either "dark" or "light"
    if ($theme == "dark" || $theme == "light") {

        setcookie("theme", $theme, time() + (2 * 30), "/");// Set a cookie to store the user's theme preference for 2 months
    }
}

header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
// Redirect the user back to the previous page or to index.php if no referrer is available
exit();

?>
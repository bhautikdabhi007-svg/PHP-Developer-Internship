<!-- This PHP script handles the theme selection for the College Event Registration Portal.
    It checks if a theme parameter is provided in the URL and sets a cookie accordingly. -->

<?php
if (isset($_GET['theme'])) {
    $theme = $_GET['theme'];
    // Validate the theme value to ensure it's either "dark" or "light"
    if ($theme == "dark" || $theme == "light") {
        // Set a cookie to remember the user's theme preference for 60 seconds (2 * 30 seconds)
        setcookie("theme", $theme, time() + (2 * 30), "/");
    }
}
// Redirect the user back to the previous page or to the index page if no referrer is available
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit();

?>
<?php
session_start();

// Start the session to manage user data across pages
include 'header.php';
include 'nav.php';
?>

<!-- Main container for the Home Page content -->
<div class="container">

    <h2>Welcome to Home Page</h2>

    <form method="POST"><!-- Form to capture user's name -->
        <label>Enter Your Name:</label>

        <input type="text" name="username" required>

        <button type="submit">Save Name</button>
    </form>

    // Display a welcome message if the user's name is already stored in the session
    <?php
    if (isset($_POST['username'])) {

    // Save the user's name in the session after trimming whitespace
        $_SESSION['username'] = trim($_POST['username']);

        echo "<h3>Name saved successfully!</h3>";
    }

    // Display a welcome message if the user's name is already stored in the session
    if (isset($_SESSION['username'])) {
        echo "<h3>Welcome " .
        htmlspecialchars($_SESSION['username']) .
        "</h3>";
    }
    ?>
    // Provide links for the user to navigate to other pages
    <h3>Choose Website Theme</h3>
    // Links to switch between light and dark themes
    <a href="theme.php?theme=light">Light Theme</a>

    |

    <a href="theme.php?theme=dark">Dark Theme</a>

</div>
// Include the footer for consistent page layout
<?php include 'footer.php'; ?>
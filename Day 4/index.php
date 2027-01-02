<?php
session_start();
// Start the session to store user data across pages
include 'header.php';
include 'nav.php';
?>

<div class="container">
    <h2>Welcome to Home Page</h2>

    <form method="POST">
        <label>Enter Your Name:</label>
        <input type="text" name="username" required>
        <button type="submit">Save Name</button>
    </form>

    <?php
    // Check if the form is submitted and the username is set
    if (isset($_POST['username'])) {
    // Trim the input to remove any leading or trailing whitespace and store it in the session
        $_SESSION['username'] = trim($_POST['username']);
        echo "<h3>Name saved successfully!</h3>";
    }

    if (isset($_SESSION['username'])) {
        echo "<h3>Welcome " .
        htmlspecialchars($_SESSION['username']) .
        "</h3>";
    }
    ?>

    <h3>Choose Website Theme</h3>
    <a href="theme.php?theme=light">Light Theme</a>
    |
    <a href="theme.php?theme=dark">Dark Theme</a>

</div>

<?php include 'footer.php'; ?>
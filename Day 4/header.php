<!DOCTYPE html>
<html>
<head>
    <title>College Event Registration Portal</title>
// This is the header.php file for the College Event Registration Portal. It contains the HTML structure and styling for the webpage, including the header section with the title of the portal.
    <style>
        body {
            font-family: Arial;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 20px;
        }

        header {
            background: #2563eb;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background: #222;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }

        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }

        .light {
            background: white;
            color: black;
            min-height: 100vh;
        }

        .dark {
            background: #222;
            color: white;
            min-height: 100vh;
        }
    </style>
</head>
// The body tag includes a dynamic class based on the user's selected theme stored in cookies. If no theme is set, it defaults to 'light'.
<body class="<?php echo htmlspecialchars($_COOKIE['theme'] ?? 'light'); ?>">
// The header section displays the title of the College Event Registration Portal.
<header>
    <h1>College Event Registration Portal</h1>
</header>
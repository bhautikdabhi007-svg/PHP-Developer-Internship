
<?php

// Set Indian Time Zone
date_default_timezone_set("Asia/Kolkata");

// Student Information
$name = "Dabhi Bhautik";
$today = date("d-m-Y");
$phpVersion = phpversion();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Developer Internship - Day 1</title>
</head>
<body>

    <h1>PHP Developer Internship</h1>

    <h2>Day 1: Environment Setup</h2>

    <p><strong>Name:</strong> <?php echo $name; ?></p>

    <p><strong>Today's Date:</strong>
        <?php echo $today; ?>
    </p>

    <p><strong>PHP Version:</strong>
        <?php echo $phpVersion; ?>
    </p>

</body>
</html>

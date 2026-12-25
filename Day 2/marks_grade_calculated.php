<!--Marks-Grade-Calculator-->
<?php
    $marks = 88; 

    if ($marks >= 90) {
        echo "Grade: A";
    } elseif ($marks >= 80) {
        echo "Grade: B";
    } elseif ($marks >= 70) {
        echo "Grade: C";
    } elseif ($marks >= 60) {
        echo "Grade: D";
    } else {
        echo "Grade: F";
    }
?>
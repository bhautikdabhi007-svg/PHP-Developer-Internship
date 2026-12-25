<!--Switch case-->
<?php
    $grade = 'B';
    switch ($grade) {
        case 'A':
            echo "Excellent!\n";
            break;
        case 'B':
            echo "Good!\n";
            break;
        case 'C':
            echo "Average!\n";
            break;
        default:
            echo "Invalid grade.\n";
    }
?>
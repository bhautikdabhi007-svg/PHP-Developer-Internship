<!--Function-->
<?php
// This function is used to calculate the grade
function calculateGrade($score) {
    // Implementation for calculating grade
    if ($score >= 90) {
        return 'A';
    } elseif ($score >= 80) {
        return 'B';
    } elseif ($score >= 70) {
        return 'C';
    } elseif ($score >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}
calculateGrade(85);
echo calculateGrade(85); // Output: B
?>
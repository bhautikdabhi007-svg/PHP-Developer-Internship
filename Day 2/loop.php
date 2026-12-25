<!--loops-->
<?php
    // For loop
    for ($i = 0; $i < 5; $i++) {
        echo "For Loop: $i\n";
    }

    // While loop
    $j = 1;
    while ($j <= 5) {
        echo "While Loop: $j\n";
        $j++;
    }

    // Do-while loop
    $a = 1;
    do {
        echo "Do-while Loop: $a\n";
        $a++;
    } while ($a <= 5);

    //Foreach Loop
    $car = array("BMW","Vellfire","Scorpio");
    foreach($car as $value)
        {
            echo $value ."\n";
        }
?>
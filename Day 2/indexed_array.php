<!--Single Dimensional (Indexed) Array.
this array use to element have indexs starting from 0-->

<?php
    $colors = array("red", "green", "blue");
    echo "The first color is: $colors[0]\n";
    echo "The second color is: $colors[1]\n";
    echo "The third color is: $colors[2]\n";
?>

<!--Associative Array.
this array use to elements use named keys insted of numeric indexes.-->

<?php
    $array = array(
        "name" => "Dabhi Bhautik", 
        "age" => 19, 
        "city" => "Dhandhuka");

    foreach($array as $key => $value)
        {
            echo $key." = ". $value."\n";
        }
?>
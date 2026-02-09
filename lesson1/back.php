<?php
    echo "Backend";
    $num1 = $_GET["num1"];
    $num2 = $_GET["num2"];
    $sum = $num1 + $num2;

    echo "<br/> You entered: " . $num1 . " and " . $num2;
    echo "<br/> The sum is: " . $sum;
?>
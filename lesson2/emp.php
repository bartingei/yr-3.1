<?php
//Age =18  If you have a degree then you can join the major think else, regular rank ,If age is less than 18 you can't be employed, however if you are a degree holder you can Join as a regular rank.

$age = 20;
$degree = "Y";

if ($age >= 18) {
    if ($degree == "Y") {
        echo "You can join the major rank.";
    } else {
        echo "You can join as a regular rank.";
    }
} else {
    
    if ($degree == "Y") {
        echo "You can join as a regular rank.";
    } else {
        echo "You can't be employed.";
    }
}

?>
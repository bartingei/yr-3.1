<?php
    // declare using define
    // to declare constants in php 

    // constants do not start with a dollar sign ($) and are global in scope, meaning they can be accessed anywhere in a script without regard to variable scoping rules.

    // define("CONSTANT_NAME", "value");

    // variables are containers whose values cannot change during program execution

    define("age", 21 );

    echo age;

    $x = "john";
    $y = "5";
    $z = 5.5;

    echo gettype($x);

    $number = 9;
    $str = "Beijing";
    printf("<br> <br> There are %u million bicycles in %s. ", $number, $str);



?>

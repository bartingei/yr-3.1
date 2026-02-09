<?php
    echo "Backend";
    $Length = $_POST["length"];
    $width = $_POST["width"];
    $area = $Length * $width;

    echo "<br/> The area of the rectangle is: " . $area;
?>
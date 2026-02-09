<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        table{
            border-collapse: collapse;

        }
        td,th{
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php

        /**for( $i; $i <= 5; $i++ ){
            print("MMU <br>");
        }

        */

        // printing numbers divisible by 2 between 20 and 50

        for($num = 20; $num <= 50; $num += 2){
            echo $num."<br>";
        }
        echo "<br>". "using modulus" . "<br><br>";

        for($num = 20; $num <= 50; $num += 2){
            if($num % 2 == 0){
                print($num . "\t ");
            }
        }

        $sum = 0;
        for($number = 1; $number <= 10 ;  $number ++){
            $sum += $number;
        }

        print("<br> total sum: " . $sum);

        echo "<br> print sum of numbers divisible by 5 from 1 to 100 <br> ";

        $count = 0;
        $summation = 0;
        for($a = 1; $a <= 100; $a ++){
            if($a % 5 == 0){
                print $a. "<br>";
                $count +=1;
                $summation += $a;
            }
        }
        print("Total: ". $summation);
        print(" <br> Total number of items: ". $count);


        echo "<br> <br> printing numbers between 1 and 10 in descending order <br>";

        for($i = 10; $i >= 1; $i--){
            print($i . "<br>");
        }

        // program to calculate the sum between all numbers divisible by 3 from 100 down to 1
        $total = 0;
        for($x = 100; $x >= 1; $x --){
            if($x % 3 == 0){
                echo $x. "<br>";
                $total += $x;
            }
            
        }
        echo $total;

        for($y = 0; $y <= 50; $y += 5){
            echo "<br>" .$y. "\t";
        }

        echo "<br><br>";


        //printing asterisks
        echo "printing asterisks on a horizontal line <br>";
        for($z = 0; $z <= 5; $z++){
            echo "*" . "\t";
        }

        echo "<br><br>";

        echo "printing asterisks on a descending line <br>";
        for($z = 0; $z <= 5; $z++){
            echo "*" . "<br>";
        }

        echo  "triangle <br>";
        for($i = 1; $i <= 5; $i++){
            for($j = 1; $j <= $i; $j++){
                echo "*";
            }
            echo "<br>";
        }

        echo "<br> descending triangle <br>";
        for($i = 5; $i >= 1; $i--){
            for($j = 1; $j <= $i; $j++){
                echo "*";
            }
            echo "<br>";
        }

        echo "<h2>"."While loop"."</h2>";
        $h = 0;
        while($h <= 10){
            echo $h;
            $h += 1;
        }
        ?>

        <table>
            <?php
                echo "<h2>"."Multiplication table "."</h2>";
                for($i = 1; $i <= 9; $i++){
                    echo "<tr>";
                    for($j = 1; $j <= 9; $j ++){
                        echo "<td>". $i * $j ."\t". "</td>";
                    }
                    echo "</tr>";
                }
            ?>
        </table>

        
</body>
</html>
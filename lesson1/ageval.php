<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="ageval.php" method="POST">
    <input type="text" name="num1" placeholder="Enter num 1"><br>
    <input type="text" name="num2" placeholder="Enter num 2"><br>
    <input type="submit" name="submit" value="Submit"><br>
</form>

</body>
</html>

<?php
/*
    $age = $_POST["age"];

    if($age >= 18){
        print "You are an adult.";
    }
    else{
        print "You are a minor.";
    }
*/

if(isset($_POST["submit"])){
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];

    $sum = $num1 + $num2;

    echo "The sum of ". $num1. " and ". $num2. " is: " . $sum;
}


?>
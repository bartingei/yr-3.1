<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="commission.php" method="POST">
    <input type="text" name="sales" placeholder="Enter Sales Amount"><br>
    <input type="submit" name="submit" value="Calculate Commission"><br>



</body>
</html>

<?php
// program to calculate commission
$sales = $_POST['sales'];
$commission = 0;
$salary = 15000;
$name = "John Doe";


echo str_repeat(".", 50) . "<br>";

echo "Employee Name: " . $name . "\t\t";

if($sales >= 10000){
    $commission = $sales * 0.10;
    echo "Your commission is: ksh." . $commission. "<br><br>";
}
else if($sales <10000){
    $commission = $sales * 0.05;
    echo "Your commission is: ksh." . $commission. "<br><br>";
}
//calculate gross pay there will be taxation too

$gross_pay= $salary + $commission; 
echo "\nYour gross pay is: ksh." . $gross_pay. "\t\t";

if($gross_pay > 50000){
    $net_salary = $gross_pay - ($gross_pay * 0.30); // Assuming 30% tax
    echo "\nYour net salary is: ksh." . $net_salary. "<br><br>";
}
else{
    $net_salary = $gross_pay - ($gross_pay * 0.15); // Assuming 15% tax
    echo "\nYour net salary is: ksh." . $net_salary. "<br>";
}

echo str_repeat(".", 50) . "<br>";

?>
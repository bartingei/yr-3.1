<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px auto;
        }
        td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        td:first-child {
            font-weight: bold;
            width: 40%;
        }
    </style>
</head>
<body>

<form action="commission.php" method="POST">
    <input type="text" name="sales" placeholder="Enter Sales Amount"><br>
    <input type="submit" name="submit" value="Calculate Commission"><br>
</form>

<?php
if(isset($_POST['submit'])){
    $sales = $_POST['sales'];
    $commission = 0;
    $salary = 15000;
    $name = "John Doe";

    // Calculate commission
    if($sales >= 10000){
        $commission = $sales * 0.10;
    } else {
        $commission = $sales * 0.05;
    }

    // Calculate gross pay
    $gross_pay = $salary + $commission;

    // Calculate tax and net pay
    if($gross_pay > 50000){
        $tax = $gross_pay * 0.30;
    } else {
        $tax = $gross_pay * 0.15;
    }
    $net_salary = $gross_pay - $tax;

    // Display in table format
    echo str_repeat("=", 50) . "<br>";
    echo "<table>";
    echo "<tr><td>Employee Name:</td><td>" . $name . "</td></tr>";
    echo "<tr><td>Basic Salary:</td><td>Ksh. " . number_format($salary, 2) . "</td></tr>";
    echo "<tr><td>Commission:</td><td>Ksh. " . number_format($commission, 2) . "</td></tr>";
    echo "<tr><td>Gross Pay:</td><td>Ksh. " . number_format($gross_pay, 2) . "</td></tr>";
    echo "<tr><td>Tax:</td><td>Ksh. " . number_format($tax, 2) . "</td></tr>";
    echo "<tr><td>Net Salary:</td><td>Ksh. " . number_format($net_salary, 2) . "</td></tr>";
    echo "</table>";
    echo str_repeat("=", 50) . "<br>";
}
?>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
            flex-direction: column;
            
        }
    </style>
</head>
<body>
    
</body>
</html>
<?php
$n1 = $_POST['name'];
echo "<p><img src='rose.png' alt='flower' height='100px' style='float:right;' ></p>";
echo "<center><font color='green' face='arial' size='6'>WELCOME</font></center>";
echo "<center><b>$n1</b><font color='green'> !!! </font></center>";
echo "<img src='rose.png' alt='flower' height='100px' style='float:left;'>";
?>
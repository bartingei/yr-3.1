<html>
<body>
<form action="" method="post">
<br><center><h1><u>ARMSTRONG</u></h1></center>
<br><table bgcolor="Crimson" align="center">
<tr><td><br><input type="text" name="n" placeholder="Enter the Input"></td></tr>
<tr><td><br><br><center><br><br>
<input type="submit" value="&nbsp;&nbsp; SUBMIT &nbsp;&nbsp;">
<br><br></center></td></tr></table>
</form>
<?php
if(isset($_POST['n']) && !empty($_POST['n'])) {
    $n1 = (int)$_POST["n"];
    $m = $n1;
    $s = 0;
    $num_digits = strlen((string)$n1);
    while($n1 > 0) {
        $r = $n1 % 10;
        $n1 = (int)($n1 / 10);
        $s += pow($r, $num_digits);
    }
    echo '<table align="center" border="2" width="38%"><tr align="center"><td><br><font color="Crimson">';
    if($m == $s) {
        echo "<h2>$m is an Armstrong Number</h2>";
    } else {
        echo "<h2>$m is not an Armstrong Number</h2>";
    }
    echo '</font></td></tr></table>';
}
?>
</body>
</html>

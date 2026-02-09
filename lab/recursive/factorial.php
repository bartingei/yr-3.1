<?php
$m = $_POST["n"];
function factorial($m) {
    if ($m < 2) return 1; else
    return ($m * factorial($m - 1));
}
$f = factorial($m);
echo '<br><table border="2" align="center"><tr><td>';
echo '<center><font face="arial" size="15" color="crimson">FACTORIAL</font><br><br>';
echo '<b></b>';
echo '<font face="arial" size="10"><br>Given Digit = ' . $m . '<br>';
echo '<br><font color="green">';
echo 'Factorial = ' . $f;
echo '</center></font>';
echo '</td></tr></table>';
?>

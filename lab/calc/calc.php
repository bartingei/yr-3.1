<?php
if (isset($_POST['disp'])) {
    $f = $_POST['f'];
    $s = $_POST['s'];
    $ch = $_POST['ch'];
    $res = 0;

    switch ($ch) {
        case 'ADDITION':
            $res = $f + $s;
            break;
        case 'SUBTRACTION':
            $res = $f - $s;
            break;
        case 'MULTIPLICATION':
            $res = $f * $s;
            break;
        case 'DIVISION':
            if ($s != 0) {
                $res = $f / $s;
            } else {
                $res = 'Error: Division by zero';
            }
            break;
        default:
            $res = 'Invalid operation';
    }
}
?>

<html>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh;">
<form action="" method="post">
<table align="center" border="3" width="20%"><br><br>
<tr bgcolor="forestgreen"><td align="center" colspan="2">
<font color="white" face="arial black" size="5">CALCULATOR</font></td></tr>
<tr><td><input type="button" value="Enter First Input"></td>
<td><input type="text" name="f"></td></tr>
<tr><td><input type="button" value="Enter Second Input"></td>
<td><input type="text" name="s"></td></tr>
<tr><td><input type="button" value="Select Your Choice"></td>
<td><center><select name="ch">
<option>ADDITION</option>
<option>SUBTRACTION</option>
<option>MULTIPLICATION</option>
<option>DIVISION</option>
</center></select></td></tr>
<tr><td><input type="submit" value="RESULT" name="disp"></td>
<td><input type="text" value="<?php echo isset($res) ? $res : ''; ?>" readonly="true"/>
</td></tr></table>
</form>
</body>
</html>

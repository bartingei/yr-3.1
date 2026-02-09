<?php
error_reporting(1);
$day = 0;
$yr = 0;
$mon = 0;
if (isset($_POST['b1'])) {
    $d1 = $_POST['t1'];
    $d2 = $_POST['t2'];
    $arr = explode("/", $d1);
    $brr = explode("/", $d2);

    // Assuming format dd/mm/yyyy
    $current_day = (int)$arr[0];
    $current_month = (int)$arr[1];
    $current_year = (int)$arr[2];

    $dob_day = (int)$brr[0];
    $dob_month = (int)$brr[1];
    $dob_year = (int)$brr[2];

    if ($current_day < $dob_day) {
        $current_day += 30;
        $current_month -= 1;
    }

    $day = $current_day - $dob_day;

    if ($current_month < $dob_month) {
        $current_month += 12;
        $current_year -= 1;
    }

    $mon = $current_month - $dob_month;
    $yr = $current_year - $dob_year;
}
?>

<html>
<body>
<form method="POST">
<table border="2" align="center" bordercolor="darkviolet">
<tr><br><br><td align="center" colspan="2" bgcolor="darkviolet"><font color="white">
<br><h2><b>AGE CALCULATOR</b></h2></font></td></tr>
<tr><td align="center"><b>Enter current date</b></td>
<td align="center"><input type="text" name="t1" placeholder="dd/mm/yyyy" autofocus></td></tr>
<tr><td align="center"><b>Enter Your DOB</b></td>
<td align="center"><input type="text" name="t2" placeholder="dd/mm/yyyy"></td></tr>
<tr><td align="center" colspan="2"><input type="submit" name="b1" value="calculate">
</td></tr>
<tr><td align="center"><b>Your Age</b></td>
<td align="center">
<?php
echo $yr . ' years ' . $mon . ' months ' . $day . ' days';
?>
</td></tr>
</table>
</form>
</body>
</html>

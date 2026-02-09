<?php
if (isset($_POST['f']) && isset($_POST['s'])) {
    $a = $_POST['f'];
    $b = $_POST['s'];

    function big($a, $b) {
        if ($a > $b) {
            return $a;
        } else {
            return $b;
        }
    }

    function large($a, $b) {
        $n = big($a, $b);
        echo '<br><br><table align="center" border="3"><tr align="center"><td>';
        echo '<h1><font color="darkblue">Nesting Function</font></h1>';
        echo '<b><u>Given Values:</u></b><br><br>First Value &nbsp;&nbsp;&nbsp; = ' . $a;
        echo '<br>Second Value = ' . $b;
        echo '<br><h3><font color="darkred" face="cooper black">Large value = ' . $n . '</font></h3></td></tr></table>';
    }

    large($a, $b);
} else {
    echo 'Please submit the form with values for f and s.';
}

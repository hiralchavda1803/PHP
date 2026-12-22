<!-- SI =  p*r*t/100 -->



<!DOCTYPE html>
<html>
<head>
    <title>Simple Interest</title>
</head>
<body>

<h2>Simple Interest</h2>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Principal</td>
    <td><input type="number" name="p" required></td>
</tr>

<tr>
    <td>Enter Rate</td>
    <td><input type="number" name="r" required></td>
</tr>

<tr>
    <td>Enter Time</td>
    <td><input type="number" name="t" required></td>
</tr>

<tr>
    <td colspan="2" align="center">
        <input type="submit" name="submit" value="Calculate">
        <input type="reset" value="Reset">
    </td>
</tr>

</table>

</form>

</body>
</html>


<?php

if(isset($_POST['submit']))
{
    $p = $_POST['p'];
    $r = $_POST['r'];
    $t = $_POST['t'];

    $si = ($p * $r * $t) / 100;

    echo "<h3>Simple Interest Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Principal</td><td>$p</td></tr>";

    echo "<tr><td>Rate</td><td>$r</td></tr>";

    echo "<tr><td>Time</td><td>$t</td></tr>";

    echo "<tr><td>Simple Interest</td><td>$si</td></tr>";

    echo "</table>";
}

?>

<!-- SI = 10000*5*2/100 = 1000 -->
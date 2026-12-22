<!-- Ans = 2*3.14*r*r -->


<!DOCTYPE html>
<html>
<head>
    <title>Circle Area</title>
</head>
<body>

<h2>Circle Area</h2>

<h3>GET Method</h3>

<form method="GET">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Radius</td>
    <td><input type="number" name="r" required></td>
</tr>

<tr>
    <td colspan="2" align="center">
        <input type="submit" name="get" value="Calculate">
    </td>
</tr>

</table>

</form>

<?php

if(isset($_GET['get']))
{
    $r = $_GET['r'];

    $ans = 2 * 3.14 * $r * $r;

    echo "<h3>GET Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Radius</td><td>$r</td></tr>";
    echo "<tr><td>Circle Area</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

<hr>

<h3>POST Method</h3>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Radius</td>
    <td><input type="number" name="r" required></td>
</tr>

<tr>
    <td colspan="2" align="center">
        <input type="submit" name="post" value="Calculate">
    </td>
</tr>

</table>

</form>

<?php

if(isset($_POST['post']))
{
    $r = $_POST['r'];

    $ans = 2 * 3.14 * $r * $r;

    echo "<h3>POST Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Radius</td><td>$r</td></tr>";
    echo "<tr><td>Circle Area</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

</body>
</html>

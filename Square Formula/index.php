<!-- Ans = a*a + (2*a*b) + (b*b) -->

<!DOCTYPE html>
<html>
<head>
    <title>Square Formula</title>
</head>
<body>

<h2>Square Formula</h2>

<h3>GET Method</h3>

<form method="GET">

<table border="1" cellpadding="10">

<tr>
    <td>Enter First Number</td>
    <td><input type="number" name="a" required></td>
</tr>

<tr>
    <td>Enter Second Number</td>
    <td><input type="number" name="b" required></td>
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
    $a = $_GET['a'];
    $b = $_GET['b'];

    $ans = ($a * $a) + (2 * $a * $b) + ($b * $b);

    echo "<h3>GET Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>First Number</td><td>$a</td></tr>";
    echo "<tr><td>Second Number</td><td>$b</td></tr>";
    echo "<tr><td>Answer</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

<hr>

<h3>POST Method</h3>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Enter First Number</td>
    <td><input type="number" name="a" required></td>
</tr>

<tr>
    <td>Enter Second Number</td>
    <td><input type="number" name="b" required></td>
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
    $a = $_POST['a'];
    $b = $_POST['b'];

    $ans = ($a * $a) + (2 * $a * $b) + ($b * $b);

    echo "<h3>POST Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>First Number</td><td>$a</td></tr>";
    echo "<tr><td>Second Number</td><td>$b</td></tr>";
    echo "<tr><td>Answer</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

</body>
</html>

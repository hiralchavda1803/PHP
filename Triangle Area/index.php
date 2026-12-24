
<!DOCTYPE html>
<html>
<head>
    <title>Triangle Area</title>
</head>
<body>

<h2>Triangle Area</h2>

<h3>GET Method</h3>

<form method="GET">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Base</td>
    <td><input type="number" name="b" required></td>
</tr>

<tr>
    <td>Enter Height</td>
    <td><input type="number" name="h" required></td>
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
    $b = $_GET['b'];
    $h = $_GET['h'];

    $ans = (1/2) * $b * $h;

    echo "<h3>GET Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Base</td><td>$b</td></tr>";
    echo "<tr><td>Height</td><td>$h</td></tr>";
    echo "<tr><td>Triangle Area</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

<hr>

<h3>POST Method</h3>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Base</td>
    <td><input type="number" name="b" required></td>
</tr>

<tr>
    <td>Enter Height</td>
    <td><input type="number" name="h" required></td>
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
    $b = $_POST['b'];
    $h = $_POST['h'];

    $ans = (1/2) * $b * $h;

    echo "<h3>POST Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Base</td><td>$b</td></tr>";
    echo "<tr><td>Height</td><td>$h</td></tr>";
    echo "<tr><td>Triangle Area</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

</body>
</html>

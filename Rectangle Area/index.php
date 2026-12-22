<!-- Length*Width -->


<!DOCTYPE html>
<html>
<head>
    <title>Rectangle Area</title>
</head>
<body>

<h2>Rectangle Area</h2>

<h3>GET Method</h3>

<form method="GET">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Length</td>
    <td><input type="number" name="l" required></td>
</tr>

<tr>
    <td>Enter Width</td>
    <td><input type="number" name="w" required></td>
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
    $l = $_GET['l'];
    $w = $_GET['w'];

    $ans = $l * $w;

    echo "<h3>GET Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Length</td><td>$l</td></tr>";
    echo "<tr><td>Width</td><td>$w</td></tr>";
    echo "<tr><td>Rectangle Area</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

<hr>

<h3>POST Method</h3>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Enter Length</td>
    <td><input type="number" name="l" required></td>
</tr>

<tr>
    <td>Enter Width</td>
    <td><input type="number" name="w" required></td>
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
    $l = $_POST['l'];
    $w = $_POST['w'];

    $ans = $l * $w;

    echo "<h3>POST Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Length</td><td>$l</td></tr>";
    echo "<tr><td>Width</td><td>$w</td></tr>";
    echo "<tr><td>Rectangle Area</td><td>$ans</td></tr>";

    echo "</table>";
}

?>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill</title>
</head>
<body>
    <h2>Electricity Bill</h2>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Customer Name</td>
    <td><input type="text" name="name" required></td>
</tr>

<tr>
    <td>Enter Units</td>
    <td><input type="number" name="units" required></td>
</tr>

<tr>
    <td colspan="2" align="center">
        <input type="submit" name="submit" value="Calculate Bill">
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
    $name = $_POST['name'];
    $units = $_POST['units'];

    if($units <= 100)
    {
        $bill = $units * 1.50;
    }
    else
    {
        if($units <= 200)
        {
            $bill = (100 * 1.50) + (($units - 100) * 2.50);
        }
        else
        {
            if($units <= 300)
            {
                $bill = (100 * 1.50) + (100 * 2.50) + (($units - 200) * 3.50);
            }
            else
            {
                $bill = (100 * 1.50) + (100 * 2.50) + (100 * 3.50) + (($units - 300) * 5);
            }
        }
    }

    echo "<h3>Electricity Bill Result</h3>";

    echo "<table border='1' cellpadding='10'>";

    echo "<tr><td>Customer Name</td><td>$name</td></tr>";

    echo "<tr><td>Total Units</td><td>$units</td></tr>";

    echo "<tr><td>Total Bill</td><td>$bill</td></tr>";

    echo "</table>";
}

?>
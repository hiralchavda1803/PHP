<!-- I = p*n*r  -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interest Amount</title>
</head>
<body>

<h2>Find Interest Amount</h2>

<form method="POST">

    Principal Amount:
    <input type="number" name="p" required>
    <br><br>

    Number of Years:
    <input type="number" name="n" required>
    <br><br>

    Rate of Interest:
    <input type="number" name="r" required>
    <br><br>

    <button type="submit" name="submit">Calculate</button>

</form>


<?php

if(isset($_POST['submit']))
{
    $p = $_POST['p'];

    $n = $_POST['n'];

    $r = $_POST['r'];

    $interest = ($p * $n * $r) / 100;

    echo "<h3>Principal Amount: $p</h3>";

    echo "<h3>Number of Years: $n</h3>";

    echo "<h3>Rate of Interest: $r%</h3>";

    echo "<h3>Interest Amount: $interest</h3>";

}

?>

</body>
</html>



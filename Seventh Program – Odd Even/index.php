<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Odd Even</title>
</head>
<body>

    <h2>Check Odd or Even</h2>

<form method="POST">

    Enter Number:
        <input type="number" name="num" required>
        <br><br>

    <button type="submit" name="submit">Check Number</button>

</form>

<?php

    if(isset($_POST['submit']))
    {
        $num = $_POST['num'];

        if($num % 2 == 0)
        {
            echo "<h3>Number is Even</h3>";
        }
        else
        {
            echo "<h3>Number is Odd</h3>";
        }
    }

?>

</body>
</html>
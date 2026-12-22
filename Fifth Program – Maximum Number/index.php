
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maximum Number</title>
</head>
<body>

    <h2>Find Maximum Number</h2>

    <form method="POST">

        Enter First Number:
        <input type="number" name="num1" required>
        <br><br>

        Enter Second Number:
        <input type="number" name="num2" required>
        <br><br>

        <button type="submit" name="submit">Check Maximum</button>

    </form>

    <?php

    if(isset($_POST['submit']))
    {
        $num1 = $_POST['num1'];

        $num2 = $_POST['num2'];

        if($num1 > $num2)
        {
            echo "<h3>Maximum Number is: $num1</h3>";
        }
        else if($num2 > $num1)
        {
            echo "<h3>Maximum Number is: $num2</h3>";
        }
        else
        {
            echo "<h3>Both Numbers are Equal</h3>";
        }
    }

    ?>

</body>
</html>

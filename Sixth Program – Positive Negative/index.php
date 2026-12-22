
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Positive Negative</title>
</head>
<body>

    <h2>Check Positive or Negative</h2>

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

        if($num > 0)
        {
            echo "<h3>Number is Positive</h3>";
        }
        else if($num < 0)
        {
            echo "<h3>Number is Negative</h3>";
        }
        else
        {
            echo "<h3>Number is Zero</h3>";
        }
    }

    ?>

</body>
</html>


<!DOCTYPE html>
<html>
<head>
    <title>Profit or Loss</title>
</head>
<body>

    <h2>Profit or Loss</h2>

    <form method="POST">

        Buying Price:
        <input type="number" name="buying" required>
        <br><br>

        Selling Price:
        <input type="number" name="selling" required>
        <br><br>

        <input type="submit" name="submit" value="Calculate">

    </form>

    <?php

    if(isset($_POST['submit']))
    {
        $buying = $_POST['buying'];
        $selling = $_POST['selling'];

        if($selling > $buying)
        {
            $profit = $selling - $buying;
            echo "Profit = " . $profit;
        }
        else if($buying > $selling)
        {
            $loss = $buying - $selling;
            echo "Loss = " . $loss;
        }
        else
        {
            echo "No Profit No Loss";
        }
    }

    ?>

</body>
</html>

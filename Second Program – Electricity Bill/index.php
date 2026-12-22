
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill</title>
</head>
<body>

    <h2>Find Electricity Bill</h2>

    <form method="POST">

        Enter Unit:
        <input type="number" name="unit" required>
        <br><br>

        <button type="submit" name="submit">Calculate</button>

    </form>

    <?php

    if(isset($_POST['submit']))
    {
        $unit = $_POST['unit'];

        $rupees = 5;

        $amount = $unit * $rupees;

        $facilityAmount = ($amount * 20) / 100;

        $totalAmount = $amount + $facilityAmount;

        echo "<h3>Amount: $amount</h3>";

        echo "<h3>Facility Amount: $facilityAmount</h3>";

        echo "<h3>Total Amount: $totalAmount</h3>";
    }

    ?>

</body>
</html>

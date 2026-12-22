
<?php

$totalTip = 0;
$perPerson = 0;

if(isset($_POST['submit']))
{
    $bill = $_POST['bill'];
    $tax = $_POST['tax'];
    $persons = $_POST['persons'];
    $tip = $_POST['tip'];

    if($persons > 0)
    {
        $total = $bill + $tax;

        $totalTip = ($total * $tip) / 100;

        $perPerson = $totalTip / $persons;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tip Calculator</title>

    <style>

        body
        {
            font-family: Arial, sans-serif;
            background: #f1f3f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container
        {
            background: white;
            width: 400px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2
        {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        label
        {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        input, select
        {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            box-sizing: border-box;
            margin-bottom: 20px;
        }

        button
        {
            width: 100%;
            padding: 15px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover
        {
            background: #43a047;
        }

        .result
        {
            background: #f8f9fa;
            padding: 18px;
            margin-top: 25px;
            border-radius: 10px;
            color: #333;
            font-size: 17px;
            font-weight: bold;
        }

    </style>

</head>
<body>

    <div class="container">

        <h2>💰 Tip Calculator</h2>

        <form method="POST">

            <label>Total Bill Amount (₹)</label>
            <input type="number" name="bill" placeholder="Enter bill amount" min="0" step="any" required>

            <label>Tax Amount (₹)</label>
            <input type="number" name="tax" placeholder="Enter tax amount" min="0" step="any" required>

            <label>Number of Persons</label>
            <input type="number" name="persons" placeholder="Enter number of persons" min="1" required>

            <label>Tip Percentage (%)</label>

            <select name="tip">

                <option value="5">5%</option>
                <option value="10">10%</option>
                <option value="15">15%</option>
                <option value="20">20%</option>

            </select>

            <button type="submit" name="submit">Calculate Tip</button>

        </form>

        <?php

        if(isset($_POST['submit']))
        {
            if($persons > 0)
            {
                echo "<div class='result'>";

                echo "Total Tip: ₹" . number_format($totalTip, 2);

                echo "<br><br>";

                echo "Per Person: ₹" . number_format($perPerson, 2);

                echo "</div>";
            }
            else
            {
                echo "<p>Enter valid number of persons.</p>";
            }
        }

        ?>

    </div>

</body>
</html>

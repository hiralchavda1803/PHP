<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Marks</title>
</head>
<body>
    <h2>Student Marks Calculator</h2>

    <form method = "POST">
    Maths: 
    <input type="number" name="maths" required>
    <br><br>
    
    Science:
    <input type="number" name="science" required>
    <br><br>

    English:
    <input type="number" name="english" required>
    <br><br>

    <button type="submit" name="submit">Calculate</button>

</form>
    
</body>
</html>



<?php

if(isset($_POST['submit']))
{
    $maths = $_POST['maths'];
    $science = $_POST['science'];
    $english = $_POST['english'];

    $sum = $maths + $science + $english;

    $average = $sum / 3;

    $percentage = ($sum / 300) * 100;

    echo "<h3>Total Marks: $sum</h3>";

    echo "<h3>Average: $average</h3>";

    echo "<h3>Percentage: $percentage%</h3>";
}

?>

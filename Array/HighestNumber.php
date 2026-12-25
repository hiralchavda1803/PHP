
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Highest Number</title>
</head>
<body>

<h2>Highest Number</h2>

<?php

$number = array(25, 80, 45, 95, 60, 30);

$max = $number[0];

for ($i = 1; $i < count($number); $i++)
{
    if ($number[$i] > $max)
    {
        $max = $number[$i];
    }
}

echo "Highest Number: " . $max;

?>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverse Array</title>
</head>
<body>

<h2>Reverse Array</h2>

<?php

$number = array(10, 20, 30, 40, 50);

for ($i = count($number) - 1; $i >= 0; $i--)
{
    echo $number[$i] . "&nbsp;&nbsp;&nbsp;";
}

?>

</body>
</html>

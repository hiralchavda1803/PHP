
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Even Marks</title>
</head>
<body>

<h2>Even Marks</h2>

<?php

$marks = array(45, 60, 75, 80, 90, 35, 50);

for ($i = 0; $i < count($marks); $i++)
{
    if ($marks[$i] % 2 == 0)
    {
        echo $marks[$i] . "<br>";
    }
}

?>

</body>
</html>

<!-- *
* *
* * *
* * * * -->

<!DOCTYPE html>
<html>
<head>
    <title>Right Triangle Star Pattern</title>

    <style>
        body {
            font-size: 30px;
            text-align: center;
        }
    </style>

</head>
<body>

<h2>Right Triangle Star Pattern</h2>

<?php

for($i=1; $i<=4; $i++)
{
    for($j=1; $j<=$i; $j++)
    {
        echo "* ";
    }

    echo "<br>";
}

?>

</body>
</html>
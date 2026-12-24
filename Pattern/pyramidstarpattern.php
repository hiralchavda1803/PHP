<!DOCTYPE html>
<html>
<head>
    <title>Pyramid Star Pattern</title>
    <style>
        body {
            font-size: 30px;
        }

    </style>
</head>
<body>

<h2>Pyramid Star Pattern</h2>

<pre>


<?php
for($i=1; $i<=4; $i++)
{
    for($j=1; $j<=4-$i; $j++)
    {
        echo "  ";
    }

    for($k=1; $k<=$i; $k++)
    {
        echo "* ";
    }

    echo "\n";
}
?>
</pre>

</body>
</html>
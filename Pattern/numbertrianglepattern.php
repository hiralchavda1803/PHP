<!--1
    1 2
    1 2 3
    1 2 3 4 -->



<!DOCTYPE html>
<html>
<head>
    <title>Number Triangle Pattern</title>

    <style>
        body {
            font-size: 30px;
        }

    </style>

</head>
<body>

<h2>Number Triangle Pattern</h2>

<pre>
<?php

for($i=1; $i<=4; $i++)
{
    for($j=1; $j<=$i; $j++)
    {
        echo $j . " ";
    }

    echo "\n";
}

?>
</pre>

</body>
</html>
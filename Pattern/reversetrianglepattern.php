<!DOCTYPE html>
<html>
<head>
    <title>Reverse Star Triangle Pattern</title>

    <style>
        body {
            font-size: 30px;
            text-align: center;
        }

        pre {
            text-align: left;
            display: inline-block;
            font-size: 30px;
        }
    </style>

</head>
<body>

<h2>Reverse Star Triangle Pattern</h2>

<pre>
<?php

for($i=4; $i>=1; $i--)
{
    for($j=1; $j<=$i; $j++)
    {
        echo "* ";
    }

    echo "\n";
}

?>
</pre>

</body>
</html>
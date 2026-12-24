<!DOCTYPE html>
<html>
<head>
    <title>Hollow Square Star Pattern</title>

    <style>
        body {
            font-size: 30px;
        }

    </style>

</head>
<body>

<h2>Hollow Square Star Pattern</h2>

<pre>
<?php

for($i=1; $i<=4; $i++)
{
    for($j=1; $j<=4; $j++)
    {
        if($i==1 || $i==4 || $j==1 || $j==4)
        {
            echo "* ";
        }
        else
        {
            echo " ";
        }
    }

    echo "\n";
}

?>
</pre>

</body>
</html>
<!--A
    A B
    A B C
    A B C D -->


<!DOCTYPE html>
<html>
<head>
    <title>Multiplication Table</title>

    <style>
        body {
            font-size: 30px;
        
        }
    </style>

</head>
<body>

<h2>Multiplication Table from 1 to 5</h2>


<pre>
<?php

for($i=1; $i<=5; $i++)
{
    for($j=1; $j<=5; $j++)
    {
        echo ($i * $j) . " ";
    }

    echo "\n";
}


?>
</pre>

</body>
</html>
<!--A
    A B
    A B C
    A B C D -->


<!DOCTYPE html>
<html>
<head>
    <title>Alphabet Triangle Pattern</title>

    <style>
        body {
            font-size: 30px;
        
        }
    </style>

</head>
<body>

<h2>Alphabet Triangle Pattern</h2>

<pre>
<?php

for($i=1; $i<=4; $i++)
{
    for($j=1; $j<=$i; $j++)
    {
        echo chr(64 + $j) . " ";
    }

    echo "\n";
}

?>
</pre>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Floyd's Triangle</title>
    <style>
        body {
            font-size: 30px;
          
        }
    </style>
</head>
<body>

<h2>Floyd's Triangle</h2>

<pre>
<?php
$num = 1;

for($i=1; $i<=4; $i++)
{
    for($j=1; $j<=$i; $j++)
    {
        echo $num . " ";
        $num++;
    }
    echo "\n";
}
?>
</pre>

</body>
</html>
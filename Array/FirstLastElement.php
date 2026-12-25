
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Last Element</title>
</head>
<body>

<h2>First and Last Element of Array</h2>

<?php

$number = array(10,20,30,40,50);
echo "First Element:" .$number[0]. "<br>";
echo "Last Element:"  .$number[count($number)-1];

?>

</body>
</html>

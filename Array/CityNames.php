
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Names</title>
</head>
<body>

<h2>City Names</h2>

<?php

$city = array("Rajkot", "Ahmedabad", "Surat", "Vadodara", "Jamnagar");

for ($i = 0; $i < count($city); $i++)
{
    echo $city[$i] . "<br>";
}

echo "<br>Total Cities: " . count($city);

?>

</body>
</html>

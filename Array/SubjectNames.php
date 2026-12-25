
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Names</title>
</head>
<body>

<h2>Subject Names</h2>

<?php

$subject = array("PHP", "JavaScript", "HTML", "CSS", "React");

for ($i = 0; $i < count($subject); $i++)
{
    echo $subject[$i] . "<br>";
}

?>

</body>
</html>

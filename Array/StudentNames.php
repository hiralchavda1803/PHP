
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Names</title>
</head>
<body>

<h2>Student Names</h2>

<?php 
$student = array("Hiral","Shruti","Rajal","Ansi");

for ($i = 0; $i < count($student); $i++)
{
    echo $student[$i]."<br>";
}
?>

</body>
</html>

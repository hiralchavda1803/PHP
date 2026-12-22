
<!DOCTYPE html>
<html>
<head>
    <title>Student Grading System</title>
</head>
<body>

<h2>Student Grading System</h2>

<form method="POST">

<table border="1" cellpadding="10">

<tr>
    <td>Student Name</td>
    <td><input type="text" name="name" required></td>
</tr>

<tr>
    <td>Enter Marks</td>
    <td><input type="number" name="marks" required></td>
</tr>

<tr>
    <td colspan="2" align="center">
        <input type="submit" name="submit" value="Submit">
        <input type="reset" value="Reset">
    </td>
</tr>

</table>

</form>
</body>
</html>



<?php

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $marks = $_POST['marks'];

    echo "<h3>Student Result</h3>";

    if($marks >= 90)
    {
        $grade = "A+";
    }
    else if($marks >= 80)
    {
        $grade = "A";
    }
    else if($marks >= 70)
    {
        $grade = "B";
    }
    else if($marks >= 60)
    {
        $grade = "C";
    }
    else if($marks >= 35)
    {
        $grade = "Pass";
    }
    else
    {
        $grade = "Fail";
    }

    echo "<table border='1' cellpadding='10'>";
    echo "<tr><td>Student Name</td><td>$name</td></tr>";
    echo "<tr><td>Marks</td><td>$marks</td></tr>";
    echo "<tr><td>Grade</td><td>$grade</td></tr>";
    echo "</table>";
}

?>



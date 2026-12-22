
<!DOCTYPE html>
<html>
<head>
    <title>Voting Eligibility</title>
</head>
<body>

    <h2>Voting Eligibility Checker</h2>

    <h3>Using GET Method</h3>

    <form method="GET">
        Enter Your Age:
        <input type="number" name="age" required>
        <input type="submit" name="get" value="Check">
    </form>

    <?php

    if(isset($_GET['get']))
    {
        $age = $_GET['age'];

        if($age >= 18)
        {
            echo "You are Eligible for Voting";
        }
        else
        {
            echo "You are Not Eligible for Voting";
        }
    }

    ?>

    <hr>

    <h3>Using POST Method</h3>

    <form method="POST">
        Enter Your Age:
        <input type="number" name="age" required>
        <input type="submit" name="post" value="Check">
    </form>

    <?php

    if(isset($_POST['post']))
    {
        $age = $_POST['age'];

        if($age >= 18)
        {
            echo "You are Eligible for Voting";
        }
        else
        {
            echo "You are Not Eligible for Voting";
        }
    }

    ?>

</body>
</html>

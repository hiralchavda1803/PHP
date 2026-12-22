
<!DOCTYPE html>
<html>
<head>
    <title>Healthy or Not</title>
</head>
<body>

    <h2>Healthy or Not</h2>

    <h3>Using GET Method</h3>

    <form method="GET">
        Enter Your Weight:
        <input type="number" name="weight" required>
        <input type="submit" name="get" value="Check">
    </form>

    <?php

    if(isset($_GET['get']))
    {
        $weight = $_GET['weight'];

        if($weight >= 50)
        {
            echo "You are Healthy";
        }
        else
        {
            echo "You are Not Healthy";
        }
    }

    ?>

    <hr>

    <h3>Using POST Method</h3>

    <form method="POST">
        Enter Your Weight:
        <input type="number" name="weight" required>
        <input type="submit" name="post" value="Check">
    </form>

    <?php

    if(isset($_POST['post']))
    {
        $weight = $_POST['weight'];

        if($weight >= 50)
        {
            echo "You are Healthy";
        }
        else
        {
            echo "You are Not Healthy";
        }
    }

    ?>

</body>
</html>

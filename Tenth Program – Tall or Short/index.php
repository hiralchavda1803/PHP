
<!DOCTYPE html>
<html>
<head>
    <title>Tall or Short</title>
</head>
<body>

    <h2>Tall or Short</h2>

    <h3>Using GET Method</h3>

    <form method="GET">
        Enter Your Height (in cm):
        <input type="number" name="height" required>
        <input type="submit" name="get" value="Check">
    </form>

    <?php

    if(isset($_GET['get']))
    {
        $height = $_GET['height'];

        if($height >= 150)
        {
            echo "You are Tall";
        }
        else
        {
            echo "You are Short";
        }
    }

    ?>

    <hr>

    <h3>Using POST Method</h3>

    <form method="POST">
        Enter Your Height (in cm):
        <input type="number" name="height" required>
        <input type="submit" name="post" value="Check">
    </form>

    <?php

    if(isset($_POST['post']))
    {
        $height = $_POST['height'];

        if($height >= 150)
        {
            echo "You are Tall";
        }
        else
        {
            echo "You are Short";
        }
    }

    ?>

</body>
</html>


<!DOCTYPE html>
<html>
<head>
    <title>Star Pattern</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: black;
            color: white;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        h2 {
            font-size: 35px;
            margin-bottom: 20px;
        }

        .pattern {
            font-family: monospace;
            font-size: 50px;
            line-height: 1.4;
            text-align: center;
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <h2>Star Pattern</h2>

    <div class="pattern">
        <?php

        echo "&nbsp;&nbsp;&nbsp;&nbsp;*<br>";
        echo "&nbsp;&nbsp;&nbsp;* *<br>";
        echo "&nbsp;&nbsp;* * *<br>";
        echo "&nbsp;* * * *<br>";
        echo "* * * * *<br>";

        ?>
    </div>

</body>
</html>

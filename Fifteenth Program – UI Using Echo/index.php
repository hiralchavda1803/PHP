
<!DOCTYPE html>
<html>
<head>
    <title>UI Using Echo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 100%;
            height: 100vh;
            background-color: #10152b;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .box {
            background-color: #202020;
            width: 90%;
            max-width: 650px;
            padding: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 3px solid #00e5ff;
        }

        pre {
            color: #00e5ff;
            font-size: clamp(12px, 2vw, 22px);
            font-family: monospace;
            line-height: 1.5;
            text-shadow: 0 0 6px #00e5ff;
        }
    </style>

</head>

<body>

<div class="box">

<pre><?php

echo "* * * * * * * * * * * * * * * *<br>";
echo "*                             *<br>";
echo "*                             *<br>";
echo "*      1. Insert Records      *<br>";
echo "*                             *<br>";
echo "*      2. View Records        *<br>";
echo "*                             *<br>";
echo "*      3. Delete Records      *<br>";
echo "*                             *<br>";
echo "*      4. Update Records      *<br>";
echo "*                             *<br>";
echo "* * * * * * * * * * * * * * * *<br>";

?></pre>

</div>

</body>
</html>


<!DOCTYPE html>
<html>
<head>
    <title>Home Pattern</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            width: 100%;
            background-color: #10152b;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .home {
            width: 95vw;
            height: 95vh;
            background-color: #202020;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        pre {
            color: #00ffcc;
            font-family: monospace;
            font-size: clamp(12px, 2vw, 22px);
            line-height: 1.35;
            text-shadow: 0 0 6px #00ffcc;
            white-space: pre;
        }
    </style>
</head>

<body>

<div class="home">

<pre><?php

echo "        * * * * * * * * * * * * *\n";
echo "      *   *                       *\n";
echo "    *       *                       *\n";
echo "  *           *                       *\n";
echo "* * * * * * * * * * * * * * * * * * * * *\n";
echo "*             *                         *\n";
echo "*             *                         *\n";
echo "*             *                         *\n";
echo "*   * * * *   *                         *\n";
echo "*   *     *   *                         *\n";
echo "*   *     *   *                         *\n";
echo "*   *     *   *                         *\n";
echo "* * * * * * * * * * * * * * * * * * * * *\n";

?></pre>

</div>

</body>
</html>

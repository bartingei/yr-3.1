<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }
        div{
            font-size: 20px;
            color: green;
            font-family: jokerman;
            text-align: center;
            width: 30%;
            margin: 10px;
        }
        p{
            font-size: 18px;
            color: darkblue;
            font-weight: bold;
            align-items:center;
            font-family: Arial, Helvetica, sans-serif;
        }
        .double{
            border-style: double;
        }
        .dashed{
            border-style: dashed;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="double">
        GREETING TEXT
    </div>
    <div class="dashed">
        <form action="gre.php" method="post">
            <p>Enter the text</p>
            <input type="text" name="name" placeholder="Enter your name"><br>
            <input type="submit" value="&nbsp;&nbsp;SUBMIT&nbsp;&nbsp;"><br>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .cont{
            width: 300px;
            margin: auto;
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        input{
            margin: 5px;
        }
        /**styling the outputs position */
        body{
            position: relative;
        }



    </style>
</head>
<body>

    <div class="cont">
        <h2>Form Input</h2>
        <form action="back.php" method="GET">
            <label for="num">Num 1: </label>
            <input type="text" name="num1" id="num"><br>
            <label for="num">Num 2: </label>
            <input type="text" name="num2" id="num"><br>
            <input type="submit" value="click" name="submit">
            
        </form>
    </div>
    
</body>
</html>

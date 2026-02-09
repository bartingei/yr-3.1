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
        <h2>Area of a rectangle</h2>
        <form action="back.php" method="POST">
            <p>Length: <input type="text" name = "length"></p>
            <p>Width: <input type="text" name = "width"><br></p>

            
            <input type="submit" value="Calculate Area" name="submit">  
        </form>
    </div>
    
</body>
</html>
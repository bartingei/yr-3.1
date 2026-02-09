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
        form{
            border: 2px solid black;
            padding: 20px;
            background-color: lightblue;
        }
        input[type="number"]{
            padding: 5px;
            margin: 10px 0;
            width: 100%;
        }
        input[type="submit"]{
            padding: 10px 20px;
            background-color: green;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <form action="nest.php" method="post">
        <label for="val1">First Value:</label>
        <input type="number" id="val1" name="f" required><br><br>
        <label for="val2">Second Value:</label>
        <input type="number" id="val2" name="s" required><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
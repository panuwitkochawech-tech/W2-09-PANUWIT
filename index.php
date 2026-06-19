<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณปริมาตรทรงสี่เหลี่ยม</title>
    <style>
        body {
            background-color: #e0f2fe; 
            font-family: Arial, sans-serif; 
            padding: 20px;
            
            display: flex;
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }

        form {
            background-color: white; 
            padding: 30px;
            border-radius: 10px; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
        }
    </style>
</head>
<body>
    
    <h1>งานที่ 2 ภาณุวิชญ์ คชเวช BIT2/5 เลขที่9</h1>

    <form action="result.php" method="post">
        <label for="width">ความกว้าง :</label>
        <input type="number" name="width" step="any" required> <br><br>

        <label for="length">ความยาว :</label>
        <input type="number" name="length" step="any" required> <br><br>

        <label for="height">ความสูง :</label>
        <input type="number" name="height" step="any" required> <br><br>
        
        <button type="submit">คำนวณปริมาตร</button>
    </form>

</body>
</html>
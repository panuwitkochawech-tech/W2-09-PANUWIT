<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณปริมาตร</title>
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

        .result-box {
            background-color: white; 
            padding: 30px;
            border-radius: 10px; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
            line-height: 1.8; 
            text-align: left; 
            min-width: 250px; 
        }

        
        .btn-home {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 16px;
            background-color: #0284c7;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            transition: background-color 0.2s;
        }
        .btn-home:hover {
            background-color: #0369a1;
        }
    </style>
</head>
<body>

    <div class="result-box">
        <?php
            
            $width = $_POST["width"];
            $length = $_POST["length"];
            $height = $_POST["height"];

            
            $volume = $width * $length * $height;

            
            echo "<h3>ผลการคำนวณปริมาตร</h3>";
            echo "<strong>ความกว้าง :</strong> " . number_format($width, 2) . " หน่วย<br>";
            echo "<strong>ความยาว :</strong> " . number_format($length, 2) . " หน่วย<br>";
            echo "<strong>ความสูง :</strong> " . number_format($height, 2) . " หน่วย<br>";
            echo "<hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 15px 0;'>";

            echo "<strong>ปริมาตรทรงสี่เหลี่ยมรวม :</strong> <span style='color: #0284c7; font-size: 1.2em;'>" . number_format($volume, 2) . "</span> ลูกบาศก์หน่วย<br>";
        ?>
        
        <a href="index.php" class="btn-home">← กลับหน้าแรก</a>

</div>
    </div>

</body>
</html>
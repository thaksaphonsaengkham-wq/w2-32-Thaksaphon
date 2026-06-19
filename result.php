<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="result-row">
    <?php
   $ft_value = $_POST["ft_value"]; // สมมติว่าผู้ใช้กรอกมา 10 ฟุต

    $meters = $ft_value * 0.3048; // ใช้สูตรคูณด้วย 0.3048

    echo "คำนวณเป็นเมตร : " . $meters . " เมตร" ."<br>" ."<br>"; // ผลลัพธ์จะได้ 3.048 เมตร
    ?>

    </div>


    <a href="index.php">กลับหน้าแรก</a>
</body>
</html>
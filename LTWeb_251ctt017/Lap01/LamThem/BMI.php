<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính BMI</title>
</head>
<body>
    <?php
    $hight = 1.68;
    $weight = 70;
    $bmi = $weight / ($hight * $hight);
    $tên="Phan Văn Phới";
    echo "<h1>Chương trình tính BMI</h1>";
    echo "<p>Tên Bệnh Nhân: $tên</p>";
    echo "<p>Chiều cao: $hight m</p>";
    echo "<p>Cân nặng: $weight kg</p>";
    if($bmi<18.5){
        echo "<p>BMI:</p>",number_format($bmi, 2)," - Gầy";
    }
    elseif($bmi>=18.5 && $bmi<=24){
        echo "<p>BMI: " . number_format($bmi, 2) . " - Bình thường</p>";
    }
    else{
        echo "<p>BMI: " . number_format($bmi, 2) . " - Béo phì</p>";

    }
    
    ?>
    </body>
</html>
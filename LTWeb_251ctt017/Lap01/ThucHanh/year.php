<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính Năm Nhuận</title>
</head>
<body>
    <?php
    $nam = 2026;
    $thang=2;
    $nhuan=false;
    echo "<h1>Chương trình kiểm tra năm nhuận</h1>";
    if($nam % 4 == 0 && $nam % 100 != 0 || $nam % 400 == 0){
        echo "<p>Năm $nam là năm nhuận</p>";
          $nhuan=true;
    }else{
        echo "<p>Năm $nam không phải là năm nhuận</p>";
        echo "<p>Tháng $thang chỉ có 28 ngày</p>"; 
    }
    if($nhuan==true && $thang==2){
        echo "<p>Tháng $thang có 29 ngày</p>";
    }
    ?>
</body>
</html>
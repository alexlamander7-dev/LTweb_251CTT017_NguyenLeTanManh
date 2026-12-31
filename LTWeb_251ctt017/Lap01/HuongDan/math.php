<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính Toán</title>
</head>
<body>
    <?php
    $soA = 10;
    $soB = 5;
    $phepToan="+";
    echo "<h1>Chương trình tính toán</h1>";
    echo "<p>A=<strong>$soA</strong>; B=<strong>$soB</strong>; Phép toán: <strong>$phepToan</strong></p>";  
    if($phepToan=="+"){
        $ketQua=$soA+$soB;
        echo "<p>Kết quả: <strong>$ketQua</strong></p>";
    }elseif($phepToan=="-"){
        $ketQua=$soA-$soB;
        echo "<p>Kết quả: <strong>$ketQua</strong></p>";
    }elseif($phepToan=="*"){
        $ketQua=$soA*$soB;
        echo "<p>Kết quả: <strong>$ketQua</strong></p>";
    }elseif($phepToan=="/"){
        if($soB != 0){
            $ketQua=$soA/$soB;
            echo "<p>Kết quả: <strong>$ketQua</strong></p>";
        } else {
            echo "<p style='color: red;'>Lỗi: Không thể chia cho 0</p>";
        }
    }
    ?>
</body>
</html>
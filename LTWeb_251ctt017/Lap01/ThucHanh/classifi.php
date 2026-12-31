<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xếp Loại Sinh Viên</title>
</head>
<body>
    <?php
    $diemTb=8.5;
    echo"<p>Điểm trung bình của sinh viên A: <strong>$diemTb</strong></p>";
    if($diemTb>=9){
        echo"<p>Xếp loại: <strong>Xuất sắc</strong></p>";
    }
    elseif($diemTb>=8&&$diemTb<9){
        echo"<p>Xếp loại: <strong>Giỏi</strong></p>";
    }
    elseif($diemTb>=6.5&&$diemTb<8){
        echo"<p>Xếp loại: <strong>Khá</strong></p>";
    }
    elseif($diemTb>=5&&$diemTb<6.5){
        echo"<p>Xếp loại: <strong>Trung bình</strong></p>";
    }
    else{
        echo"<p>Xếp loại: <strong>Yếu</strong></p>";
    }
    ?>
</body>
</html>
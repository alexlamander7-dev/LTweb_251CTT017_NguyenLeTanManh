<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chuyển Đổi Nhiệt Độ</title>
</head>
<body>
    <?php
    $celius = 25;
    $fahrenheit = ($celius * 9/5) + 32;
    $kelvin = $celius + 273.15;
    echo "<h1>Chương trình chuyển đổi nhiệt độ</h1>";
    echo "<p>Nhiệt độ ban đầu: <strong>$celius C</strong></p>";
    echo "<p>Nhiệt độ sau khi chuyển đổi:</p>";
    echo "<ul>";
    echo "<li>Fahrenheit: <strong>$fahrenheit F</strong></li>";
    echo "<li>Kelvin: <strong>$kelvin K</strong></li>";
    echo "</ul>";
    ?>
</body>
</html>
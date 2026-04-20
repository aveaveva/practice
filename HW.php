<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практические задания - Типы данных и операции</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: #f5f5f5;
        }
        .task { 
            margin-bottom: 20px; 
            padding: 15px; 
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #4CAF50;
        }
        .task-title { 
            font-weight: bold; 
            color: #4CAF50;
            font-size: 1.2em;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #4CAF50;
            display: inline-block;
        }
        .task-content {
            margin-top: 10px;
            padding-left: 10px;
        }
        .result {
            background: #e8f5e9;
            padding: 8px;
            border-radius: 4px;
            margin-top: 8px;
            font-family: monospace;
        }
    </style>
</head>
<body>

<?php
    // Функция для вывода задания
    function showTask($number, $description, $result) {
        echo "<div class='task'>";
        echo "<div class='task-title'>Задание $number</div>";
        echo "<div class='task-content'>";
        echo "<div>$description</div>";
        echo "<div class='result'><strong>Результат:</strong> $result</div>";
        echo "</div>";
        echo "</div>";
    }
    
    // Задание 1: Определение типов данных
    $var1 = 10;
    $var2 = 'Юрий';
    $var3 = true;
    $var4 = 2.4;
    $var5 = [1, 2, 3];
    
    $result1 = "";
    $result1 .= "\$var1 (10) → тип: " . gettype($var1) . "<br>";
    $result1 .= "\$var2 ('Юрий') → тип: " . gettype($var2) . "<br>";
    $result1 .= "\$var3 (true) → тип: " . gettype($var3) . "<br>";
    $result1 .= "\$var4 (2.4) → тип: " . gettype($var4) . "<br>";
    $result1 .= "\$var5 ([1, 2, 3]) → тип: " . gettype($var5);
    
    showTask(1, "Определение типов данных переменных", $result1);
    
    // Задание 2: Сложение двух чисел
    $num1 = 10;
    $num2 = 5;
    $sum2 = $num1 + $num2;
    
    showTask(2, "Сложение чисел: $num1 + $num2", $sum2);
    
    // Задание 3: Конкатенация строк (имя и фамилия)
    $firstName = 'Юрий';
    $lastName = 'Кузин';
    $fullName = $firstName . ' ' . $lastName;
    
    showTask(3, "Объединение имени и фамилии: '$firstName' + '$lastName'", $fullName);
    
    // Задание 4: Сравнение строк как чисел и вывод большего
    $str1 = '10';
    $str2 = '5';
    $result4 = ($str1 < $str2) ? $str2 : $str1;
    $comparison = "$str1 < $str2 = " . (($str1 < $str2) ? 'true' : 'false');
    
    showTask(4, "Сравнение строк как чисел: '$str1' и '$str2'<br>Результат сравнения: $comparison<br>Большее значение:", $result4);
    
    // Дополнительное пояснение для задания 4
    echo "<div class='task' style='background: #fff3e0; border-left-color: #FF9800;'>";
    echo "<div class='task-title'>Пояснение к заданию 4</div>";
    echo "<div class='task-content'>";
    echo "При сравнении строк '10' и '5' как чисел, PHP преобразует их в числа.<br>";
    echo "'10' как число = 10, '5' как число = 5<br>";
    echo "10 > 5, поэтому тернарный оператор возвращает значение \$str1 ('10')";
    echo "</div></div>";
?>

</body>
</html>
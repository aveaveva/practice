<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практические задания</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .task { 
            margin-bottom: 30px; 
            padding: 15px; 
            border-left: 4px solid #4CAF50; 
            background: #f9f9f9;
            border-radius: 0 8px 8px 0;
        }
        .task-title { 
            font-weight: bold; 
            color: #4CAF50;
            font-size: 1.2em;
            margin-bottom: 10px;
        }
        .task-content {
            padding-left: 10px;
        }
        hr {
            margin: 20px 0;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

<?php
    // Функция для вывода задания
    function showTask($number, $content) {
        echo "<div class='task'>";
        echo "<div class='task-title'>Задание $number</div>";
        echo "<div class='task-content'>$content</div>";
        echo "</div>";
    }
    
    // Задание 1: Проверка возраста
    $age = 45;
    $result1 = "";
    if ($age >= 18 && $age <= 35) {
        $result1 = 'Счастливчик!';
    } else if ($age >= 1 && $age <= 17) {
        $result1 = 'Слишком молод';
    } else {
        $result1 = 'Не повезло';
    }
    showTask(1, "Возраст: $age лет<br><strong>Результат:</strong> $result1");
    
    // Задание 2: Вывод чисел от 0 до 100, кратных 2 и 5 (т.е. кратных 10)
    $numbers2 = [];
    for ($i = 0; $i <= 100; $i++) {
        if ($i % 2 == 0 && $i % 5 == 0) {
            $numbers2[] = $i;
        }
    }
    $result2 = implode(", ", $numbers2);
    showTask(2, "Числа от 0 до 100, кратные одновременно 2 и 5 (т.е. кратные 10):<br><strong>Результат:</strong> $result2");
    
    // Задание 3: Вывод данных массива
    $data = [
        "Name" => "Егор",
        "Address" => "Санкт-Петербург",
        "Phone" => "+7-921-577-66-09",
        "Mail" => "Egorik@gmail.com"
    ];
    
    $result3 = "";
    foreach ($data as $key => $value) {
        $result3 .= "Элемент в <strong>$key</strong> имеет значение <strong>$value</strong><br>";
    }
    showTask(3, "Данные пользователя:<br>$result3");
?>

</body>
</html>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практические задания</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .task { margin-bottom: 20px; padding: 10px; border-left: 3px solid #4CAF50; background: #f9f9f9; }
        .task-title { font-weight: bold; color: #4CAF50; }
    </style>
</head>
<body>
    <?php
        // Функция для вывода задания
        function showTask($number, $description, $result) {
            echo "<div class='task'>";
            echo "<div class='task-title'>Задание $number</div>";
            echo "<div>$description</div>";
            echo "<div><strong>Результат:</strong> $result</div>";
            echo "</div>";
        }
        
        // Задание 1: Преобразование строки в верхний регистр
        $str1 = 'php';
        $result1 = strtoupper($str1);
        showTask(1, 'Исходная строка: "php" → преобразовать в верхний регистр', $result1);
        
        // Задание 2: Преобразование первого символа в верхний регистр
        $str2 = 'london';
        $result2 = ucfirst($str2);
        showTask(2, 'Исходная строка: "london" → первый символ в верхний регистр', $result2);
        
        // Задание 3: Преобразование строки в нижний регистр
        $str3 = 'London';
        $result3 = strtolower($str3);
        showTask(3, 'Исходная строка: "London" → преобразовать в нижний регистр', $result3);
        
        // Задание 4: Подсчет длины строки
        $str4 = 'html css php';
        $result4 = strlen($str4);
        showTask(4, 'Исходная строка: "html css php" → количество символов', $result4);
        
        // Задание 5: Проверка длины пароля
        $password = 'qwerty123';
        $result5 = (strlen($password) > 5 && strlen($password) < 10) ? "Пароль подходит" : "Нужно придумать другой пароль";
        showTask(5, "Пароль: \"$password\" → проверка длины (от 6 до 9 символов)", $result5);
        
        // Задание 6: Проверка расширения файла
        $str6 = 'picture.jpg';
        $result6 = (substr($str6, -4) === '.png') ? "да" : "нет";
        showTask(6, "Имя файла: \"$str6\" → расширение .png?", $result6);
        
        // Задание 7: Замена точек на дефисы
        $str7 = '15.04.2026';
        $result7 = str_replace('.', '-', $str7);
        showTask(7, 'Исходная строка: "15.04.2026" → заменить "." на "-"', $result7);
        
        // Задание 8: Замена букв на цифры
        $str8 = 'xyzxyz';
        $result8 = str_replace(['x', 'y', 'z'], [1, 2, 3], $str8);
        showTask(8, 'Исходная строка: "xyzxyz" → заменить x→1, y→2, z→3', $result8);
        
        // Задание 9: Удаление всех цифр
        $str9 = '9a8b7c6d5e4f3g2h1i0';
        $result9 = preg_replace('/[0-9]/', '', $str9);
        showTask(9, 'Исходная строка: "9a8b7c6d5e4f3g2h1i0" → удалить все цифры', $result9);
        
        // Задание 10: Первое вхождение подстроки
        $str10 = 'bbb aaa bbb';
        $result10 = strpos($str10, 'b');
        showTask(10, 'Строка: "bbb aaa bbb" → первое вхождение "b"', $result10);
        
        // Задание 11: Последнее вхождение подстроки
        $str11 = 'bbb aaa bbb';
        $result11 = strrpos($str11, 'b');
        showTask(11, 'Строка: "bbb aaa bbb" → последнее вхождение "b"', $result11);
        
        // Задание 12: Вывод символов строки
        $str12 = "World";
        $chars12 = "";
        for ($i = 0; $i < strlen($str12); $i++) {
            $chars12 .= $str12[$i] . " ";
        }
        showTask(12, "Строка: \"$str12\" → вывести каждый символ", trim($chars12));
        
        // Задание 13: Переворот строки
        $str13 = "PHP is awesome";
        $reversed13 = "";
        for ($i = strlen($str13) - 1; $i >= 0; $i--) {
            $reversed13 .= $str13[$i];
        }
        showTask(13, "Строка: \"$str13\" → перевернуть", $reversed13);
        
        // Задание 14: Проверка на палиндром
        $str14 = "racecar";
        $isPalindrome14 = true;
        $length14 = strlen($str14);
        for ($i = 0; $i < $length14 / 2; $i++) {
            if ($str14[$i] !== $str14[$length14 - 1 - $i]) {
                $isPalindrome14 = false;
                break;
            }
        }
        $result14 = $isPalindrome14 ? "является палиндромом" : "не является палиндромом";
        showTask(14, "Строка: \"$str14\" → проверка на палиндром", $result14);
        
        // Задание 15: Замена пробелов на подчеркивания
        $str15 = "My PHP Script 2026";
        $result15 = "";
        for ($i = 0; $i < strlen($str15); $i++) {
            $result15 .= ($str15[$i] === " ") ? "_" : $str15[$i];
        }
        showTask(15, "Строка: \"$str15\" → заменить пробелы на '_'", $result15);
        
        // Задание 16: Переворот слов в строке
        $str16 = "я учу PHP каждый день";
        $words16 = explode(' ', $str16);
        $reversed16 = implode(' ', array_reverse($words16));
        showTask(16, "Строка: \"$str16\" → перевернуть порядок слов", $reversed16);
    ?>
</body>
</html>
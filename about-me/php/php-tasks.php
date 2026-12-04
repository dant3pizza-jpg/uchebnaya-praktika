<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP: условия и циклы</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 6px;
        }
        h3 {
            color: #3498db;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 15px 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        ul {
            list-style: none;
            padding-left: 0;
            line-height: 1.8;
        }
        .price {
            color: #27ae60;
            font-weight: bold;
        }
        .discount {
            color: #e67e22;
        }
        .final {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
        }
        var_dump, .types {
            font-family: Consolas, monospace;
            background: #eee;
            padding: 2px 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<h1>Практика PHP</h1>

<?php
echo "PHP работает!";
?>

<h2>Задача 1. Проверка числа</h2>

<?php
$number = -10;

if ($number > 0) {
    echo "Число положительное";
} elseif ($number < 0) {
    echo "Число отрицательное";
} else {
    echo "Число равно нулю";
}

echo "<br>";

if ($number % 2 == 0) {
    echo "Чётное";
} else {
    echo "Нечётное";
}
?>

<h2>Задача 2. Оценка по баллам</h2>

<?php
$score = 85;

if ($score < 0 || $score > 100) {
    echo "Ошибка: баллы от 0 до 100";
} elseif ($score >= 90) {
    echo "Оценка: 5";
} elseif ($score >= 75) {
    echo "Оценка: 4";
} elseif ($score >= 60) {
    echo "Оценка: 3";
} else {
    echo "Оценка: 2";
}
?>

<h2>Задача 3. Циклы</h2>

<?php
echo "Числа от 1 до 10:<br>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "<br><br>";

echo "Обратный отсчёт:<br>";
$i = 5;
while ($i >= 1) {
    echo $i . " ";
    $i--;
}
echo "<br><br>";

echo "Числа от 1 до 20:<br>";
for ($i = 1; $i <= 20; $i++) {
    echo $i . " ";
}
echo "<br><br>";

echo "Чётные числа от 2 до 20:<br>";
for ($i = 2; $i <= 20; $i += 2) {
    echo $i . " ";
}
echo "<br><br>";

$sum = 0;
for ($i = 1; $i <= 10; $i++) {
    $sum = $sum + $i;
}
echo "Сумма: " . $sum;
echo "<br><br>";

echo "Таблица умножения на 5:<br>";
for ($i = 1; $i <= 10; $i++) {
    echo "5 x " . $i . " = " . (5 * $i) . "<br>";
}
?>

<h2>Задача 4. Массивы</h2>

<?php
$subjects = array(
    "Математика",
    "Информатика",
    "Физика"
);

$subjects[] = "История";

echo "Первый предмет: " . $subjects[0] . "<br>";
echo "Второй предмет: " . $subjects[1] . "<br>";
echo "Третий предмет: " . $subjects[2] . "<br>";
echo "Четвёртый предмет: " . $subjects[3] . "<br>";

echo "Количество предметов: " . count($subjects);
echo "<br><br>";

echo "Все предметы:<br>";
for ($i = 0; $i < count($subjects); $i++) {
    echo ($i + 1) . ". " . $subjects[$i] . "<br>";
}
?>

<h2>Задача 5. Список предметов</h2>

<?php
$subjects = array(
    "Математика", "Информатика", "Физика", "История", "Химия"
);

echo "<ul>";
foreach ($subjects as $subject) {
    echo "<li>" . $subject . "</li>";
}
echo "</ul>";

$grades = array(5, 4, 3, 5, 4);

foreach ($grades as $grade) {
    echo "Оценка: " . $grade . "<br>";
}

$sum = 0;
foreach ($grades as $grade) {
    $sum = $sum + $grade;
}
echo "Сумма оценок: " . $sum;
?>

<h2>Успеваемость студента</h2>

<?php
$student = "Кирилл";
$grades = array(5, 4, 3, 5, 4);

echo "Студент: " . $student . "<br>";

echo "Оценки: ";
foreach ($grades as $grade) {
    echo $grade . " ";
}
echo "<br>";

echo "Количество оценок: " . count($grades) . "<br>";

$sum = 0;
foreach ($grades as $grade) {
    $sum = $sum + $grade;
}
echo "Сумма оценок: " . $sum . "<br>";

$average = $sum / count($grades);
echo "Средний балл: " . number_format($average, 2, '.', '') . "<br>";

if ($average >= 3.5 && !in_array(2, $grades)) {
    echo "Зачёт";
} else {
    echo "Незачёт";
}
?>
</body>
</html>

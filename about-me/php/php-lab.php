<!DOCTYPE html>
<html lang="ru">
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Основы PHP</title>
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
    <h1>Моя первая программа PHP</h1>

    <?php
    // ===== Задача 1 =====
    echo "<h2>Я изучаю PHP</h2>";
    echo "<p>Меня зовут Кирилл</p>";
    echo "<p>Моя группа: ИС-2К-25</p>";
    ?>

    <h2>Задача 2. Переменные</h2>

    <?php
    $name = "Кирилл";
    $group = "ИС-2К-25";
    $age = 17;
    $city = "Чебоксары";
    $course = 2;

    echo "Имя: " . $name . "<br>";
    echo "Группа: " . $group . "<br>";
    echo "Возраст: " . $age . "<br>";
    echo "Город: " . $city . "<br>";
    echo "Курс: " . $course . "<br>";
    ?>

    <h2>Задача 3. Арифметика</h2>

    <?php
    $a = 30;
    $b = 6;

    echo "Сложение: " . ($a + $b) . "<br>";
    echo "Вычитание: " . ($a - $b) . "<br>";
    echo "Умножение: " . ($a * $b) . "<br>";
    echo "Деление: " . ($a / $b) . "<br>";
    echo "Остаток от деления: " . ($a % $b) . "<br>";

    $width = 8;
    $height = 5;

    $area = $width * $height;
    $perimeter = 2 * ($width + $height);

    echo "Ширина: " . $width . "<br>";
    echo "Высота: " . $height . "<br>";
    echo "Площадь: " . $area . "<br>";
    echo "Периметр: " . $perimeter . "<br>";
    ?>

    <h2>Задача 4. Типы данных</h2>

    <?php
    $name = "Кирилл";
    $age = 17;
    $average = 4.5;
    $isStudent = true;

    var_dump($name);
    echo "<br>";

    var_dump($age);
    echo "<br>";

    var_dump($average);
    echo "<br>";

    var_dump($isStudent);
    ?>

    <h2>Задача 5. Типы данных: товары</h2>

    <?php
    $price = 1500;
    $product = "Ноутбук";
    $available = false;

    var_dump($price);
    echo "<br>";

    var_dump($product);
    echo "<br>";

    var_dump($available);
    ?>

    <h2>Информация о товаре</h2>

    <?php
    // ===== Шаг 6. Итоговая задача =====
    $product = "Клавиатура";
    $price = 2500;
    $quantity = 3;

    $total = $price * $quantity;           // общая стоимость
    $discount = $total * 0.10;             // размер скидки 10%
    $totalWithDiscount = $total - $discount; // стоимость со скидкой

    echo "Название товара: " . $product . "<br>";
    echo "Цена за одну штуку: " . $price . " рублей<br>";
    echo "Количество товаров: " . $quantity . "<br>";
    echo "Общая стоимость: " . $total . " рублей<br>";
    echo "Стоимость со скидкой: " . $totalWithDiscount . " рублей<br>";
    ?>
</body>
</html>

<!DOCTYPE html>
<html lang="ru">
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Основы PHP</title>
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
    $course = 1;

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

<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Витрина мини-магазина</title>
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

<?php
// ---------- 1. Блок «О разработчике» ----------
$studentName = "Кирилл Павлов";
$group       = "ИС-2к-25";
$course      = 2;
$city        = "Чебоксары";

echo "<h2>О разработчике</h2>";
echo "<ul>";
echo "<li>Имя: " . $studentName . "</li>";
echo "<li>Группа: " . $group . "</li>";
echo "<li>Курс: " . $course . "</li>";
echo "<li>Город: " . $city . "</li>";
echo "</ul>";

// ---------- 2. Блок «Карточка товара» ----------
echo "<h2>Карточки товаров</h2>";

// Товар 1
$product1  = "Клавиатура";
$price1    = 2500;
$quantity1 = 3;
$discount1 = 10;

$total1       = $price1 * $quantity1;
$discountSum1 = $total1 * $discount1 / 100;
$final1       = $total1 - $discountSum1;

echo "<h3>Товар 1: " . $product1 . "</h3>";
echo "<ul>";
echo "<li>Цена за штуку: " . $price1 . " руб.</li>";
echo "<li>Количество: " . $quantity1 . " шт.</li>";
echo "<li>Стоимость без скидки: " . $total1 . " руб.</li>";
echo "<li>Скидка (" . $discount1 . "%): " . $discountSum1 . " руб.</li>";
echo "<li><b>Итого со скидкой: " . $final1 . " руб.</b></li>";
echo "</ul>";

// Товар 2
$product2  = "Мышь беспроводная";
$price2    = 1200;
$quantity2 = 5;
$discount2 = 15;

$total2       = $price2 * $quantity2;
$discountSum2 = $total2 * $discount2 / 100;
$final2       = $total2 - $discountSum2;

echo "<h3>Товар 2: " . $product2 . "</h3>";
echo "<ul>";
echo "<li>Цена за штуку: " . $price2 . " руб.</li>";
echo "<li>Количество: " . $quantity2 . " шт.</li>";
echo "<li>Стоимость без скидки: " . $total2 . " руб.</li>";
echo "<li>Скидка (" . $discount2 . "%): " . $discountSum2 . " руб.</li>";
echo "<li><b>Итого со скидкой: " . $final2 . " руб.</b></li>";
echo "</ul>";

// Товар 3
$product3  = "USB-хаб";
$price3    = 800;
$quantity3 = 4;
$discount3 = 5;

$total3       = $price3 * $quantity3;
$discountSum3 = $total3 * $discount3 / 100;
$final3       = $total3 - $discountSum3;

echo "<h3>Товар 3: " . $product3 . "</h3>";
echo "<ul>";
echo "<li>Цена за штуку: " . $price3 . " руб.</li>";
echo "<li>Количество: " . $quantity3 . " шт.</li>";
echo "<li>Стоимость без скидки: " . $total3 . " руб.</li>";
echo "<li>Скидка (" . $discount3 . "%): " . $discountSum3 . " руб.</li>";
echo "<li><b>Итого со скидкой: " . $final3 . " руб.</b></li>";
echo "</ul>";

// ---------- 3. Блок «Типы данных» ----------
echo "<h2>Типы данных</h2>";

var_dump($product1);
echo "<br>";
var_dump($price1);
echo "<br>";
var_dump($quantity1);
echo "<br>";
var_dump($discount1);
echo "<br>";

$inStock = true;
$rating  = 4.7;

var_dump($inStock);
echo "<br>";
var_dump($rating);
?>

</body>
</html>

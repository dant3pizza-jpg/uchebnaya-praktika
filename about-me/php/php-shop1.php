<?php
// ==========================================
// ИНДИВИДУАЛЬНОЕ ЗАДАНИЕ: ВИТРИНА МИНИ-МАГАЗИНА
// Файл: php-shop1.php
// ==========================================

// 1. БЛОК «О РАЗРАБОТЧИКЕ»
// Замени значения на свои данные:
$studentName = "Владимиров Антон Сергеевич";
$group = "ИС 2к-25";
$course = 2;
$city = "Чебоксары";

// 2. БЛОК «КАРТОЧКИ ТОВАРОВ»
// Товар № 1
$product1 = "Наушники";
$price1 = 2500;
$quantity1 = 2;
$discount1 = 10;

// Товар № 2
$product2 = "Клавиатура";
$price2 = 3200;
$quantity2 = 1;
$discount2 = 15;

// Товар № 3
$product3 = "Компьютерная мышь";
$price3 = 1500;
$quantity3 = 3;
$discount3 = 5;

// Расчёт стоимости товара № 1
$total1 = $price1 * $quantity1;
$discountMoney1 = $total1 * $discount1 / 100;
$final1 = $total1 - $discountMoney1;

// Расчёт стоимости товара № 2
$total2 = $price2 * $quantity2;
$discountMoney2 = $total2 * $discount2 / 100;
$final2 = $total2 - $discountMoney2;

// Расчёт стоимости товара № 3
$total3 = $price3 * $quantity3;
$discountMoney3 = $total3 * $discount3 / 100;
$final3 = $total3 - $discountMoney3;

// Общая сумма заказа
$grandTotal = $final1 + $final2 + $final3;

// Переменные для пункта 3
$inStock = true;
$rating = 4.7;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Витрина мини-магазина</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background: #f1f3f5;
            color: #222;
        }
        h1, h2 {
            color: #263b55;
        }
        .block {
            background: #ffffff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 7px rgba(0,0,0,0.12);
        }
        .price {
            color: #176b3a;
            font-weight: bold;
        }
        pre {
            background: #eeeeee;
            padding: 12px;
        }
    </style>
</head>
<body>

<h1>Витрина мини-магазина</h1>

<!-- 1. О разработчике -->
<div class="block">
    <h2>1. О разработчике</h2>
    <ul>
        <li>ФИО студента: <?php echo htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8'); ?></li>
        <li>Группа: <?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></li>
        <li>Курс: <?php echo $course; ?></li>
        <li>Город: <?php echo htmlspecialchars($city, ENT_QUOTES, 'UTF-8'); ?></li>
    </ul>
</div>

<!-- 2. Карточка товара № 1 -->
<h2>2. Карточки товаров</h2>

<div class="block">
    <h3><?php echo htmlspecialchars($product1, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p>Цена за одну штуку: <?php echo $price1; ?> руб.</p>
    <p>Количество: <?php echo $quantity1; ?></p>
    <p>Общая стоимость без скидки: <?php echo $total1; ?> руб.</p>
    <p>Скидка (<?php echo $discount1; ?>%): <?php echo $discountMoney1; ?> руб.</p>
    <p class="price">Итоговая стоимость со скидкой: <?php echo $final1; ?> руб.</p>
</div>

<!-- Карточка товара № 2 -->
<div class="block">
    <h3><?php echo htmlspecialchars($product2, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p>Цена за одну штуку: <?php echo $price2; ?> руб.</p>
    <p>Количество: <?php echo $quantity2; ?></p>
    <p>Общая стоимость без скидки: <?php echo $total2; ?> руб.</p>
    <p>Скидка (<?php echo $discount2; ?>%): <?php echo $discountMoney2; ?> руб.</p>
    <p class="price">Итоговая стоимость со скидкой: <?php echo $final2; ?> руб.</p>
</div>

<!-- Карточка товара № 3 -->
<div class="block">
    <h3><?php echo htmlspecialchars($product3, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p>Цена за одну штуку: <?php echo $price3; ?> руб.</p>
    <p>Количество: <?php echo $quantity3; ?></p>
    <p>Общая стоимость без скидки: <?php echo $total3; ?> руб.</p>
    <p>Скидка (<?php echo $discount3; ?>%): <?php echo $discountMoney3; ?> руб.</p>
    <p class="price">Итоговая стоимость со скидкой: <?php echo $final3; ?> руб.</p>
</div>

<!-- Общая стоимость -->
<div class="block">
    <h2>Общая стоимость заказа</h2>
    <p class="price"><?php echo $grandTotal; ?> руб.</p>
</div>

<!-- 3. Типы данных -->
<div class="block">


<h2>3. Типы данных</h2>
    <h3>Переменные товара № 1</h3>
    <pre><?php
        var_dump($product1);
        var_dump($price1);
        var_dump($quantity1);
        var_dump($discount1);
    ?></pre>

    <h3>Дополнительные переменные</h3>
    <pre><?php
        var_dump($inStock);
        var_dump($rating);
    ?></pre>
</div>

</body>
</html>

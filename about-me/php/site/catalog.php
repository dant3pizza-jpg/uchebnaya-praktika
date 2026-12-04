<?php
require_once __DIR__ . '/functions.php';
include __DIR__ . '/header.php';
?>
<main>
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
<h2>Каталог</h2>

<?php
$products = array(
    array('name' => 'Мышь',       'price' => 1200, 'quantity' => 2),
    array('name' => 'Клавиатура', 'price' => 2500, 'quantity' => 3),
    array('name' => 'Коврик',     'price' => 500,  'quantity' => 4),
    array('name' => 'Наушники',   'price' => 3500, 'quantity' => 1)   // Пункт 17
);

$grandTotal = 0; // Пункт 19: копилка для общей суммы

foreach ($products as $product) {
    echo '<h3>' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '</h3>';
    echo '<p>Цена: ' . $product['price'] . ' руб.</p>';
    echo '<p>Количество: ' . $product['quantity'] . '</p>';
    echo '<p>Итого: ' . getTotal($product['price'], $product['quantity']) . ' руб.</p>';

    // Пункт 18: со скидкой 10% от общей стоимости товара
    echo '<p>Со скидкой: ' . getDiscountPrice(getTotal($product['price'], $product['quantity'])) . ' руб.</p>';

    // Пункт 19: прибавляем стоимость текущего товара к общей
    $grandTotal += getTotal($product['price'], $product['quantity']);
}

// Пункт 20
echo '<p><strong>Общая стоимость каталога: ' . $grandTotal . ' руб.</strong></p>';
?>

<?php include __DIR__ . '/footer.php'; ?>

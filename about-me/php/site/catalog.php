<?php
require_once __DIR__ . '/functions.php';
include __DIR__ . '/header.php';
?>
<main>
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

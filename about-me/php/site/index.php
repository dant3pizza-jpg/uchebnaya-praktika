<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Мой PHP-сайт</title></head>
<body>
<h1>Проверка функций</h1>
<?php
echo 'Всего: ' . getTotal(1500, 3) . ' руб.<br>';
echo 'Со скидкой: ' . getDiscountPrice(4500) . ' руб.<br>';

// Пункт 6: приветствие со своим именем
echo greet('Кирилл') . '<br>';

// Пункт 8: проверка rectangleArea(8, 5) — ожидается 40
echo 'Площадь прямоугольника 8 x 5: ' . rectangleArea(8, 5);
?>
</body>
</html>

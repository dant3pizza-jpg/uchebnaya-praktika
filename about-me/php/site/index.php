<?php
require_once __DIR__ . '/functions.php';
include __DIR__ . '/header.php';
?>
<main>
<h2>Главная страница</h2>
<p>Я изучаю функции и подключение PHP-файлов.</p>
<p><?php echo greet('Кирилл'); ?></p>
<p>Площадь 8 x 5: <?php echo rectangleArea(8, 5); ?></p>
<?php include __DIR__ . '/footer.php'; ?>


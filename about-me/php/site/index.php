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
<h2>Главная страница</h2>
<p>Я изучаю функции и подключение PHP-файлов.</p>
<p><?php echo greet('Кирилл'); ?></p>
<p>Площадь 8 x 5: <?php echo rectangleArea(8, 5); ?></p>
<?php include __DIR__ . '/footer.php'; ?>


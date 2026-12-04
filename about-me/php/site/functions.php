<?php

function getTotal($price, $quantity) {
    return $price * $quantity;
}

function getDiscountPrice($total) {
    return $total * 0.9;
}

// Пункт 5: приветствие
function greet($name) {
    return "Привет, " . $name . "!";
}

// Пункт 7: площадь прямоугольника
function rectangleArea($width, $height) {
    return $width * $height;
}

?>

<?php

$data = "молоко:80,хлеб:45,сыр:320,яблоки:110,шоколад:95";

$items = explode(",", $data);
$products = [];

foreach ($items as $item) {
    $parts = explode(":", $item);
    $name = trim($parts[0]);
    $price = (int)trim($parts[1]);
    $products[$name] = $price;
}

asort($products);
print_r($products);
echo "<br>";

$total = array_sum($products);
$average = round($total / count($products), 2);
echo "Общая сумма: $total руб., средняя цена: $average руб.<br>";

$expensive = array_filter($products, function($price) {
    return $price > 100;
});
print_r($expensive);
echo "<br>";

$names = array_keys($products);
sort($names);
echo implode(", ", $names);

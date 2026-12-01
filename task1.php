<?php

$login = "romanenko";

$firstThree = strtoupper(substr($login, 0, 3));
$randomNumber = rand(100, 999);
$symbols = ['!', '@', '#', '$', '%'];
$randomSymbol = $symbols[rand(0, count($symbols) - 1)];

$password = $firstThree . $randomNumber . $randomSymbol;

echo "Ваш пароль: $password<br>";

if (strlen($password) < 8) {
    $password .= "1";
}

echo "Итоговый пароль: $password (длина: " . strlen($password) . " символов)";

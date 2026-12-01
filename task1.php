<?php

$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = $rub / $usdRate;
$eur = $rub / $eurRate;

$usd = round($usd - ($usd * 0.02), 2);
$eur = round($eur - ($eur * 0.02), 2);

echo "$rub руб. = $usd долларов (с учетом комиссии)<br>";
echo "$rub руб. = $eur евро (с учетом комиссии)<br>";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена";
}

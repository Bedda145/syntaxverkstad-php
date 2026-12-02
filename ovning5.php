<?php
$tal = [3, 8, 1, 12, 5, 7, 2, 10, 6, 4];

$storre = array_filter($tal, fn($t) => $t > 5);
$dubbla = array_map(fn($t) => $t * 2, $storre);

echo "<pre>";
print_r($storre);
print_r($dubbla);

$text = "Minecraft,Fortnite,Arc Raiders";

$lista = explode(",", $text);
print_r($lista);

$ihop = implode(" | ", $lista);
echo $ihop . "\n";

$ny = str_replace("Fortnite", "Roblox", $text);
echo $ny;
echo "</pre>";
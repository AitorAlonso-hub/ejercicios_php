<?php
$numeros = range(1,100);
echo "<div class='mt-5'>";

echo "<div class='alert alert-info'>¿Los números son positivos?" . "";//funcion flecha
echo "<div class='alert alert-info'>¿Los números son multiplos de 5?" . "";//funcion flecha

$numerosPrimos = array_filter($numeros, fn($numero) => esPrimo($numero));
echo "<div class='alert alert-info'>" . implode("-", $numerosPrimos) . "</div>";

$coincidencia = array_filter($numeros, fn($numero) => cifrasIdenticas($numero));
$coincidencia = array_values($coincidencia);
if ($coincidencia !== false) {
    echo "<div class='alert alert-warning'> No se encontraron coincidencias </div>";
} else {
    echo "<div class='alert alert-alert'> Primera ocurriencia con cifras identicas </div>" . $coincidencia[0] . "</div>";
} 

$arrayAlCuadrado = array_map(fn($numero) => $numero * $numero, $numeros);
echo "<div class='alert alert-info'> Numeros al cuadrado: " . implode("-", $arrayAlCuadrado) . "</div>";

array_walk($numeros, fn(&$numero) => $numero = $numero ** 2); //** = ^
echo "<div class='alert alert-info'> Números al cuadrado: " . implode("-", $numeros) . "</div>";

echo "</div>";

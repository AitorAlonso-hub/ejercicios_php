<?php
include 'sonPositivos.php';
include 'esMultiplo.php';
include 'esPrimo.php';
include 'cifrasIdenticas.php';

$numeros = range(1, 100);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 16 - Funciones callback</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-primary text-white text-center p-4">
        <h1>Ejercicio 16</h1>
        <p>Funciones callback para arrays</p>
    </header>

    <main class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h4>Operaciones con arrays</h4>
            </div>

            <div class="card-body">

                <?php

                // ARRAY ORIGINAL

                echo '<div class="alert alert-secondary">';
                echo '<h5>Array original</h5>';
                echo implode(", ", $numeros);
                echo '</div>';


                // 1. COMPROBAR SI TODOS SON POSITIVOS

                $todosPositivos = sonPositivos($numeros);

                echo '<div class="alert alert-primary">';
                echo '<h5>1. Comprobar números positivos</h5>';

                if ($todosPositivos) {
                    echo 'Todos los números son positivos.';
                } else {
                    echo 'No todos los números son positivos.';
                }

                echo '</div>';


                // 2. COMPROBAR SI HAY MÚLTIPLOS DE 5

                $hayMultiplos = esMultiplo($numeros);

                echo '<div class="alert alert-success">';
                echo '<h5>2. Comprobar múltiplos de 5</h5>';

                if ($hayMultiplos) {
                    echo 'Hay números que son múltiplos de 5.';
                } else {
                    echo 'No hay ningún múltiplo de 5.';
                }

                echo '</div>';


                // 3. ARRAY_FILTER: EXTRAER LOS NÚMEROS PRIMOS

                $numerosPrimos = array_filter(
                    $numeros,
                    fn($numero) => esPrimo($numero)
                );

                echo '<div class="alert alert-warning">';
                echo '<h5>3. array_filter()</h5>';
                echo '<p>Números primos:</p>';
                echo implode(", ", $numerosPrimos);
                echo '</div>';


                // 4. ARRAY_FILTER: BUSCAR NÚMEROS CON CIFRAS IDÉNTICAS

                $coincidencias = array_filter(
                    $numeros,
                    fn($numero) => cifrasIdenticas($numero)
                );

                $coincidencias = array_values($coincidencias);

                echo '<div class="alert alert-info">';
                echo '<h5>4. Buscar primera coincidencia</h5>';

                if (!empty($coincidencias)) {
                    echo 'El primer número con dos cifras idénticas es: ';
                    echo '<strong>' . $coincidencias[0] . '</strong>';
                } else {
                    echo 'No se encontraron coincidencias.';
                }

                echo '</div>';


                // 5. ARRAY_MAP: CALCULAR LOS CUADRADOS

                $arrayAlCuadrado = array_map(
                    fn($numero) => $numero * $numero,
                    $numeros
                );

                echo '<div class="alert alert-danger">';
                echo '<h5>5. array_map()</h5>';
                echo '<p>Números al cuadrado:</p>';
                echo implode(", ", $arrayAlCuadrado);
                echo '</div>';


                // 6. ARRAY_WALK: MULTIPLICAR CADA NÚMERO POR DOS

                array_walk(
                    $numeros,
                    function (&$numero) {
                        $numero = $numero * 2;
                    }
                );

                echo '<div class="alert alert-dark">';
                echo '<h5>6. array_walk()</h5>';
                echo '<p>Números multiplicados por dos:</p>';
                echo implode(", ", $numeros);
                echo '</div>';

                ?>

            </div>
        </div>

    </main>

    <footer class="bg-danger text-white text-center p-3 mt-5">
        Ejercicios PHP - Relación 3
    </footer>

</body>

</html>
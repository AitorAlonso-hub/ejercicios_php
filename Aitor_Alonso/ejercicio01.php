<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $precios = [
        'Procesador' => 240.50,
        'Placa Base' => 135.00,
        'Memoria RAM' => 85.90,
        'Tarjeta Gráfica' => 450.00,
        'Disco SSD' => 75.00
    ];
    $stock = [
        'Procesador' => 4,
        'Placa Base' => 0,
        'Memoria RAM' => 12,
        'Tarjeta Gráfica' => 2,
        'Disco SSD' => 9
    ];

    $rubrica = [
        "inicial" => 0.10, // 10%
        "primera" => 0.25, // 25%
        "segunda" => 0.30, // 30%
        "tercera" => 0.35  // 35%
    ];

    // Array asociativo paralelo con las notas particulares de la persona
    $notasPersona = [
        // comparte la mismas "claves" (a.asociativo: clave "..."-> valor "...")
        "inicial" => 8.5,
        "primera" => 7.0,
        "segunda" => 6.5,
        "tercera" => 9.0
    ];

    // Contador para acumular la nota final
    $notaFinal = 0;


    // Calcular la nota final multiplicando cada nota por su peso correspondiente
    // $periodo = nombre del bucle
    foreach ($rubrica as $periodo => $porcentaje) {
        $notaFinal = $notaFinal + ($notasPersona[$periodo] * $porcentaje);
        //$notaFinal += $notasPersona[$periodo] * $porcentaje;
    }

    // Mostrar los resultados por pantalla
    echo "<h2>Detalle de calificaciones:</h2>";
    foreach ($notasPersona as $periodo => $nota) {
        $porcentajeEfectivo = $rubrica[$periodo] * 100;
        // ucfirst() = primera letra en mayus , lcfirst() = ... en minusc
        echo "Calificación " . ucfirst($periodo) . ": " . $nota . " (Peso: " . $porcentajeEfectivo . "%)<br>";
    }

    // round(valor,2) = redondea un numero dejando 2 digitos
    echo "<p>La nota final ponderada de la persona es: " . round($notaFinal, 2) . "</p>";


    // Calcular la nota final multiplicando cada nota por su peso correspondiente
    // $periodo = nombre del bucle
    foreach ($precios as $inventario => $precio) {
    };

    foreach ($stock as $inventario => $unidades) {
        $valorTotalStock = $precios[$precio] * $stock[$unidades];
        printf("%%1\$.2f = %1\$.2f <br>", $valorTotalStock);
    };

    foreach ($rubrica as $periodo => $porcentaje) {
        $notaFinal = $notaFinal + ($notasPersona[$periodo] * $porcentaje);
        //$notaFinal += $notasPersona[$periodo] * $porcentaje;
    }

    echo "<h2>Detalle de calificaciones:</h2>";


    // Mostrar los resultados por pantalla
    echo "<h2>Detalle de calificaciones:</h2>";
    foreach ($notasPersona as $periodo => $nota) {
        $porcentajeEfectivo = $rubrica[$periodo] * 100;
        // ucfirst() = primera letra en mayus , lcfirst() = ... en minusc
        echo "Calificación " . ucfirst($periodo) . ": " . $nota . " (Peso: " . $porcentajeEfectivo . "%)<br>";
    }

    // Construcción de la tabla
    echo "<table>";
    echo "<tr><td><b>DIA</b></td><td><b>TEMPERATURA</b></td></tr>";

    foreach (DIAS_SEMANA as $etiqueta => $valor) {
        echo "<tr><td>$etiqueta</td><td>$valor</td></tr>";
    }
    echo "</table>"; // Se cierra la etiqueta de la tabla

    $num = 13;
    $num = (int) $num;

    // Comprobamos que el número sea natural
    if ($num >= 0) {

        // Array donde guardaremos los restos
        $binario = [];

        // Caso especial para el número 0
        if ($num == 0) {
            array_push($binario, 0);
        }

        // Dividimos entre 2 hasta llegar a 0
        while ($num > 0) {

            // Guardamos el resto de la división
            $resto = $num % 2;

            // Añadimos el resto al array
            /*
            array_push() sirve para añadir un elemento al final de un array
            EJEMPLO:
            En el caso de nuestro array $binario, añade el valor 
            de $resto al final del array $binario
            */
            array_push($binario, $resto);

            // División y conversión a entero
            $num = (int)($num / 2);
        }

        // Acumulador de cadenas
        $resultado = "";

        // Recorremos el array hacia atrás
        for ($i = count($binario) - 1; $i >= 0; $i--) {
            $resultado = $resultado . $binario[$i];
        }

        echo "El número en binario es: " . $resultado;
    } else {
        echo "Ese número es negativo";
    }
    ?>
</body>

</html>
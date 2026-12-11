<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado calculadora</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary-subtle">

    <div id="main" class="container text-center">

        <h2 class="text-primary mt-3">Resultado calculadora</h2>

        <div class="row mt-4">

            <div class="col-md-3"></div>

            <div class="col-md-6">

                <?php

                // Comprobamos que los datos llegan mediante POST
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                    // Recogemos los datos del formulario
                    $c_op = (string) $_POST['c_op'];
                    $n = (int) $_POST['n'];
                    $operacion = $_POST['operacion'];
                    
                    //
                    $resultado = 
                    // Realizamos Validar con match
                    $resultado = match ($operacion) {
                        "c_op" => preg_match("XX",0000),
                        "n" => filter_var($n,20,$n)
                        "suma" => sumaPares($n),
                        "potencia" => potenciaRecursiva($base, $exponente),
                        "esPrimo" => esPrimo($n),

                        default => "Operación no válida"
                    };


                    // Mostramos el resultado
                    echo "<div class='alert alert-info shadow-sm fw-bold fs-4'>";

                    echo "Resultado: $numero1 $simbolo $numero2 = $resultado";

                    echo "</div>";
                } else {

                    echo "<div class='alert alert-danger'>";
                    echo "No se han recibido datos del formulario.";
                    echo "</div>";
                }

                ?>

                <a href="ejercicio10.html" class="btn btn-primary">
                    Volver al formulario
                </a>

            </div>

            <div class="col-md-3"></div>

        </div>

    </div>

</body>

</html>
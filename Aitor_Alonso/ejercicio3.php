<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary-subtle">

    <div id="main">

        <h2 class="text-primary mt-3 container text-center">Ejercicio 3</h2>



        <main class="container mt-5">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4>Introduce un texto</h4>
                </div>

                <div class="card-body">

                    <form method="POST" id="formulario">

                        <div class="mb-3">
                            <label for="texto" class="form-label">Texto:</label>
                            <input type="text" class="form-control" id="texto" name="texto"
                                placeholder="Escribe un texto..." required>
                        </div>

                        <p>Selecciona cómo quieres mostrar el texto:</p>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox"
                                id="A_text" name="opciones[]" value="A_text">
                            <label class="form-check-label" for="A_text">
                                Analizar texto
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox"
                                id="P_list_palabras" name="opciones[]" value="P_list_palabras">
                            <label class="form-check-label" for="P_list_palabras">
                                Procesar lista de palabras
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Ejecutar
                        </button>

                    </form>

                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {

                        $texto = $_POST["texto"];
                        $opciones = $_POST["opciones"] ?? [];

                        echo '<hr>';
                        echo '<h5>Resultados:</h5>';

                        if (in_array("A_text", $opciones)) {
                            echo '<p><strong>Análisis de texto:</strong> <br>' .
                                '<i>número total de caracteres y palabras: ' . htmlspecialchars(trim($texto)) . '</i><br>' .
                                '<i>frase al revés: ' . htmlspecialchars(trim($texto)) . ' ' . htmlspecialchars(trim($texto)) . '</i><br>' .
                                '<i>palabra más larga del texto: ' . htmlspecialchars(trim($texto)) . '</i><br>' .
                                '</p>';
                        }

                        if (in_array("P_list_palabras", $opciones)) {
                            echo '<p><strong>Lista de palabras:</strong> <br> ' .
                                '<i>convertir frase en un array de palabras: ' . htmlspecialchars(strtolower($texto)) . '</i><br>' . //. explode("-", $hola) 
                                //. array_filter() .
                                '<i>aplicar array_map(): ' . htmlspecialchars(strtolower($texto)) . '</i><br>' . // array_map(htmlspecialchars(strtolower($texto))). o htmlspecialchars(array_map(strtolower($texto))) o htmlspecialchars(strtolower(array_map($texto)))
                                '<i>ordenar array alfabéticamente y mostrar en forma de lista: ' . htmlspecialchars(strtolower($texto)) . '</i><br>' .
                                '</p>';
                        }
                    }
                    ?>

                </div>
            </div>

        </main>



    </div>

</body>

</html>
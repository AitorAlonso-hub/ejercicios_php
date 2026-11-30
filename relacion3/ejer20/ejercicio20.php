<?php

$errores = [];
$datosValidos = false;

$nombre = "";
$email = "";
$notasPersona = [];

$rubrica = [
    "inicial" => 0.10,
    "primera" => 0.25,
    "segunda" => 0.30,
    "tercera" => 0.35
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recoger y sanitizar el nombre
    $nombre = trim($_POST["nombre"] ?? "");

    // Validar el nombre con una expresión regular
    if ($nombre == "") {
        $errores[] = "El nombre es obligatorio.";
    } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $nombre)) {
        $errores[] = "El nombre contiene caracteres no permitidos.";
    }

    // 2. Sanitizar y validar el email
    $email = filter_var(
        trim($_POST["email"] ?? ""),
        FILTER_SANITIZE_EMAIL
    );

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    // 3. Recoger y validar las notas
    foreach ($rubrica as $periodo => $porcentaje) {

        $nota = $_POST[$periodo] ?? "";

        if ($nota === "" || !is_numeric($nota)) {
            $errores[] = "La nota de " . $periodo . " debe ser numérica.";
        } elseif ($nota < 0 || $nota > 10) {
            $errores[] = "La nota de " . $periodo . " debe estar entre 0 y 10.";
        } else {
            $notasPersona[$periodo] = (float)$nota;
        }
    }

    // 4. Comprobar si no hay errores
    if (empty($errores)) {

        $datosValidos = true;

        // Calcular la nota final ponderada
        $notaFinal = 0;

        foreach ($rubrica as $periodo => $porcentaje) {
            $notaFinal += $notasPersona[$periodo] * $porcentaje;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas ponderadas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-primary text-white text-center py-4">
        <h1>Cálculo de notas ponderadas</h1>
        <p class="mb-0">Evaluación mediante porcentajes</p>
    </header>

    <main class="container my-5">

        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Datos del alumno</h4>
                    </div>

                    <div class="card-body">

                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" method="POST">

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                    value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico:</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <hr>

                            <h5 class="mb-3">Introduce las calificaciones</h5>

                            <?php
                            $etiquetas = [
                                "inicial" => "Evaluación inicial (10%)",
                                "primera" => "Primera evaluación (25%)",
                                "segunda" => "Segunda evaluación (30%)",
                                "tercera" => "Tercera evaluación (35%)"
                            ];

                            foreach ($etiquetas as $campo => $etiqueta):
                            ?>

                                <div class="mb-3">
                                    <label for="<?= $campo ?>" class="form-label">
                                        <?= $etiqueta ?>:
                                    </label>

                                    <input type="number" class="form-control"
                                        id="<?= $campo ?>" name="<?= $campo ?>"
                                        min="0" max="10" step="0.1" required
                                        value="<?= htmlspecialchars($_POST[$campo] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                </div>

                            <?php endforeach; ?>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    Calcular nota final
                                </button>
                            </div>

                        </form>

                        <?php if (!empty($errores)): ?>

                            <div class="alert alert-danger mt-4">
                                <h5>Se han encontrado errores:</h5>

                                <ul class="mb-0">
                                    <?php foreach ($errores as $error): ?>
                                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                        <?php endif; ?>

                        <?php if ($datosValidos): ?>

                            <div class="card mt-4 shadow-sm">

                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">Resultados del alumno</h5>
                                </div>

                                <div class="card-body">

                                    <p><strong>Nombre:</strong>
                                        <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p><strong>Email:</strong>
                                        <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <hr>

                                    <h5>Detalle de calificaciones:</h5>

                                    <?php foreach ($notasPersona as $periodo => $nota): ?>

                                        <p>
                                            Calificación <?= ucfirst($periodo) ?>:
                                            <?= $nota ?>
                                            (Peso: <?= $rubrica[$periodo] * 100 ?>%)
                                        </p>

                                    <?php endforeach; ?>

                                    <div class="alert alert-info mt-3 mb-0">
                                        <h4>Nota final ponderada: <?= round($notaFinal, 2) ?></h4>
                                    </div>

                                </div>
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <footer class="bg-danger text-white text-center py-3">
        Desarrollo Web en Entorno Servidor
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
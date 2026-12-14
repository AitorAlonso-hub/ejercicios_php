<?php
session_start(); //inicia una nueva sesión o reanuda la exisstnte mediante PHPSESSID
if (!isset($_SESSION['$secreto'])) {
    $_SESSION['$secreto'] = rand(1, 100);
}

$secreto = $_SESSION['$secreto'];

$intento = isset($_GET['intento']) ? (int)$_GET['intento'] : null;

$mensaje = "Adivina un número entre 1 y 100.";

if ($intento !== null) {
    if ($intento == $secreto) {
        $mensaje = "Has acertado, el número secreto era $secreto";
    } else if ($intento > $secreto) {
        $mensaje = "Te has PASADO";
    } else {
        $mensaje = "Te has quedado CORTO";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relación 4 - Ejercicio 4</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div id="wrapper" class="d-flex justify-content-center align-items-center">
        <form class="shadow p-3 rounded w-50" id="formulario" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
            <h2>RELACIÓN 4 - EJERCICIO 4</h2>
            <p><?php echo $mensaje; ?></p>
            <?php
            if ($intento !== $secreto) {
                echo "<input type='number' name='intento' min='1' max='100' required>";
                echo "<input class='form-control my-3 bg-primary text-white' type='submit' value='Probar'>";
            } else {
                $self = $_SERVER['PHP_SELF'];
                echo "<a href='$self'>Jugar otra vez</a>";
            }
            ?>
        </form>
    </div>
</body>

</html>
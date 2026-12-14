<?php
//si ya existe 'secreto' en la peticion get, lo conservamos
//y si es la primera vez que se carga la pag que se genere ese número aleatorio con rand()
$secreto = isset($_GET['secreto']) ? $_GET['secreto'] : rand(1, 100);

//capturamos el número introducido y es null si aún no se ha enviado ningún intento
$intento = isset($_GET['intento']) ? $_GET['intento'] : null;

$mensaje = "Adivina el número aleatorio entre 1 y 100";

if ($intento !== null) {
    if ($intento == $secreto) {
        $mensaje = "Has acertado el número secreto";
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

    <title>Relación 4 - Ejercicio 3</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div id="wrapper" class="d-flex justify-content-center align-items-center">
        <form class="shadow p-3 rounded w-50" id="formulario" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
            <h2>RELACIÓN 4 - EJERCICIO 3</h2>
            <p><?php echo $mensaje; ?></p>
            <?php
            if ($intento !== $secreto) {
                echo "<input type='number' name='intento' min='1' max='100' required>";
                echo "<input type='hidden' name='secreto' value='$secreto'>"; //campo oculto que reenvía el número secreto al servidor en la siguiente petición para no perderlo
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
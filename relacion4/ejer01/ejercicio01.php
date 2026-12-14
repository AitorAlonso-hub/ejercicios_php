<?php
session_start(); //inicia una nueva sesión o reanuda la exisstnte mediante PHPSESSID
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relación 4 - Ejercicio 1</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div id="wrapper" class="d-flex justify-content-center align-items-center">
        <form class="shadow p-3 rounded w-50" id="formulario" action=<?php echo htmlspecialchars("proceso.php") ?> method="POST">

            <div>
                <label class="form-label" for="usuario">USUARIO: <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="usuario" id="usuario">
                <div id="usuariohelp" class="form-text text-danger">El usuario es obligatorio.</div>
            </div>
            <div>
                <label class="form-label" for="contrasenya">Contraseña: <span class="text-danger">*</span></label>
                <input class="form-control" type="password" name="contrasenya" id="contrasenya">
                <div id="usuariohelp" class="form-text text-danger">La contraseña es obligatoria.</div>
            </div>
            <input class="form-control my-3" type="submit" value="Enviar">
            <?php
            if (isset($_SESSION['errorLogin'])) {
                echo "<p class='text-danger'>Usuario o contraseña desconocidos</p>";
            }
            ?>
        </form>
    </div>
    <script src="./validacion.js"></script> <!--carga el script de validación en el lado del cliente (al final del body)
                                                    asegurando que todos los elementos existen cuando se ejecuta el js -->
</body>

</html>
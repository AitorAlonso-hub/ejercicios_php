<?php
session_start(); //inicia una nueva sesión o reanuda la exisstnte mediante PHPSESSID
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relación 4 - Ejercicio 2</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div id="wrapper" class="d-flex justify-content-center align-items-center">
        <form class="shadow p-3 rounded w-50" id="formulario" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
            <h2 class="text-center">RELACIÓN 4 - EJERCICIO 2</h2>

            <?php
            if (!isset($_SESSION['a'])) { //solo se ponen a cero si la sesion no ha sido iniciada
                $_SESSION['a'] = 0;     //evitando que se reinicie en cada actualización de la pág
                $_SESSION['b'] = 0;
            }
            ?>

            <?php
            if (isset($_REQUEST['enviar'])) {
                switch ($_REQUEST['operation']) {
                    case "a+":
                        $_SESSION['a']++; //incrementamos a en 1
                        break;
                    case "a-":
                        $_SESSION['a']--; //decrementa a en 1
                        break;
                    case "b+":
                        $_SESSION['b']++; //incrementamos b en 1
                        break;
                    case "b-":
                        $_SESSION['b']--; //decrementa b en 1
                        break;
                    case "a":
                        $_SESSION['a'] = 0;
                        break;
                    case "b":
                        $_SESSION['b'] = 0;
                        break;
                    case "sd":
                        $_SESSION['a'] = 0;
                        $_SESSION['b'] = 0;
                        session_destroy(); //ponemos a 0 las variables a y b en el array _SESSION ya que session_destroy
                        break;             //borra los datos del servidor pero no vacia $_SESSION
                }
            }
            ?>
            <h1>A: <?php echo $_SESSION['a']; ?></h1>
            <h1>B: <?php echo $_SESSION['b']; ?></h1>

            <select name="operation" id="operation">
                <option value="a+">Incrementar A</option>
                <option value="a-">Decrementar A</option>
                <option value="b+">Incrementar B</option>
                <option value="b-">Decrementar B</option>
                <option value="a">Reiniciar A</option>
                <option value="b">Reiniciar B</option>
                <option value="sd">Destruir sesión</option>
            </select>
            <input class="form-control my-3 bg-primary text-white" name="enviar" type="submit" value="Enviar">

        </form>
    </div>
</body>

</html>
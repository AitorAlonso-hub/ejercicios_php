<?php
session_start();

function compruebaAcceso($id, $contrasenya)
{
    define("ID_CORRECTA", "aitor");
    define("CONTRASENYA_CORRECTA", "12345");

    return ($id == ID_CORRECTA && $contrasenya == CONTRASENYA_CORRECTA);
}

$idusuario = $_POST["usuario"]; //recogemos los datos del formulario enviados a traves del metodo post (array superglobal $_POST)
$contrasenya = $_POST["contrasenya"]; //las claves "usuario" y "contrasenya" corresponden al atributo name en el formulario

unset($_SESSION['errorLogin']); //borramos el posible mensaje de error de intentos anterior para limpiar el estado de sesión

if (compruebaAcceso($idusuario, $contrasenya)) {
    setcookie("usuario", $idusuario); //se le puede poner un tercer parámetro

    if (isset($_COOKIE['usuario'])) {
        echo "Bienvenido <br>";
        echo "Te llamas ", $_COOKIE['usuario'], "<br>";
    }
    $_SESSION['usuario'] = $idusuario;

    echo "Tu eres ", $_SESSION['usuario'], " según tu variable de sesión";
} else {
    $_SESSION['errorLogin'] = true; //guardmos una marca de error en la sesión
    header("Location: ejercicio01.php"); //redirigir al usuario de vuelta al formulario mediante una cabecera HTTP
}

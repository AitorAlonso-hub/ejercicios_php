<?php
function sonPositivos($numeros)
{
    // Revisamos cada número de la lista uno por uno
    foreach ($numeros as $numero) {

        // Si encontramos alguno que sea cero o menor (negativo)...
        if ($numero <= 0) {
            return false; // ...decimos que es FALSO y terminamos.
        }
    }

    // Si revisamos todos y ninguno era negativo, decimos que es VERDADERO
    return true;
}

<?php
function esMultiplo($numeros)
{
    foreach ($numeros as $numero) {
        $multiplos = false;
        if ($numero % 5 == 0) {
            return true;
        }
    }
    return false;
}

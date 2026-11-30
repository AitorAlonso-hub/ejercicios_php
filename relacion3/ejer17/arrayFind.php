<?php

if (!function_exists("array_find")) {

    function array_find($array, $callback)
    {
        foreach ($array as $valor) {
            if ($callback($valor)) {
                return $valor;
            }
        }

        return null;
    }
}

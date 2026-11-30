<?php

if (!function_exists("array_any")) {

    function array_any($array, $callback)
    {
        foreach ($array as $valor) {
            if ($callback($valor)) {
                return true;
            }
        }

        return false;
    }
}

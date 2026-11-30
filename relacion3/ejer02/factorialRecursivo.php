<?php

function factorialRecursivo($num)
{
    if ($num <= 1) {
        return 1;
    }

    return $num * factorialRecursivo($num - 1);
}

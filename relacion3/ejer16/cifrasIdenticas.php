<?php
function cifrasIdenticas($numero)
{
    return $numero >= 10 && $numero < 100 && ($numero % 10) == intval($numero / 10);
}

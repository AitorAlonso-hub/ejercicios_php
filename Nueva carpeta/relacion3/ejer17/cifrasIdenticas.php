<?php
function cifrasIdenticas($num)
{
    return $num >= 10 && $num < 100 && ($num % 10) == intval($num / 10);
}

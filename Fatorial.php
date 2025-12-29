<?php

declare(strict_types=1);

namespace app;

class Fatorial
{
    public static function calcular(int $numero): int
    {
        if ($numero <= 1) return 1;
        return array_product(range(1, $numero));
    }
}

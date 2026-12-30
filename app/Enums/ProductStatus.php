<?php

namespace App\Enums;

class ProductStatus
{
    const HIDDEN = 0;
    const ACTIVE = 1;
    const RECYCLED = 2;

    public static function values()
    {
        return [self::HIDDEN, self::ACTIVE, self::RECYCLED];
    }
}

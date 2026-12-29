<?php

namespace App\Enums;

class PaymentMethod
{
    const ONLINE = 'Online';
    const CASH_ON_DELIVERY = 'COD';

    public static function values()
    {
        return [
            self::ONLINE,
            self::CASH_ON_DELIVERY,
        ];
    }
}

<?php

namespace App\Support;

class Money
{
    public static function code(): string
    {
        return config('currency.code');
    }

    public static function symbol(): string
    {
        return config('currency.symbol');
    }

    public static function format(float|string|null $amount): string
    {
        return self::symbol().' '.number_format((float) $amount, 2);
    }
}

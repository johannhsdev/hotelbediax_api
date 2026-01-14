<?php

namespace App\Enum;

enum DestionationEnum: string
{
    case CITY = 'CITY';
    case BEACH = 'BEACH';
    case MOUNTAIN = 'MOUNTAIN';
    case ISLAND = 'ISLAND';
    case COUNTRYSIDE = 'COUNTRYSIDE';
    case DESERT = 'DESERT';
    case LAKE = 'LAKE';
    case SKI = 'SKI';

    public static function values(): array
    {
        return array_map(fn($c) => $c->value, self::cases());
    }
}

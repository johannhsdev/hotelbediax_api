<?php

namespace App\Enum;

enum CountryCodeEnum: string
{
    // Latam
    case VE = 'VE'; // Venezuela
    case CO = 'CO'; // Colombia
    case MX = 'MX'; // México
    case AR = 'AR'; // Argentina
    case CL = 'CL'; // Chile
    case PE = 'PE'; // Perú
    case EC = 'EC'; // Ecuador
    case BO = 'BO'; // Bolivia
    case PY = 'PY'; // Paraguay
    case UY = 'UY'; // Uruguay
    case BR = 'BR'; // Brasil
    case PA = 'PA'; // Panamá
    case CR = 'CR'; // Costa Rica
    case GT = 'GT'; // Guatemala
    case SV = 'SV'; // El Salvador
    case HN = 'HN'; // Honduras
    case NI = 'NI'; // Nicaragua
    case DO = 'DO'; // República Dominicana
    case CU = 'CU'; // Cuba

    // USA/Canada/Europa (por si aplicas)
    case US = 'US';
    case CA = 'CA';
    case ES = 'ES';

    public static function values(): array
    {
        return array_map(fn($c) => $c->value, self::cases());
    }
}

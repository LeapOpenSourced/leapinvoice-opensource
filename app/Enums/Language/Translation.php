<?php

namespace App\Enums\Language;

enum Translation: string
{
    case EN = 'en';
    case DA = 'da';
    case PL = 'pl';
    case HU = 'hu';
    case SV = 'sv';
    case NO = 'no';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return [
            self::EN->value => 'English',
            self::DA->value => 'Danish',
            self::PL->value => 'Polish',
            self::HU->value => 'Hungarian',
            self::SV->value => 'Swedish',
            self::NO->value => 'Norwegian',
        ];
    }
}

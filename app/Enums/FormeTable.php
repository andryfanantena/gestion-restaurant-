<?php

namespace App\Enums;

enum FormeTable: string
{
    case Rond = 'rond';
    case Carre = 'carre';
    case Rectangle = 'rectangle';
    case Ovale = 'ovale';

    public function label(): string
    {
        return match ($this) {
            self::Rond => 'Ronde',
            self::Carre => 'Carrée',
            self::Rectangle => 'Rectangulaire',
            self::Ovale => 'Ovale',
        };
    }
}

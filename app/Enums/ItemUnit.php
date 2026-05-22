<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ItemUnit: string implements HasLabel
{
    case Pcs = 'pcs';
    case Kg = 'kg';
    case Box = 'box';
    case Pallet = 'pallet';
    case Pack = 'pack';
    case Roll = 'roll';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pcs => 'Pieces',
            self::Kg => 'Kilogram',
            self::Box => 'Box',
            self::Pallet => 'Pallet',
            self::Pack => 'Pack',
            self::Roll => 'Roll',
        };
    }
}

<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum VehicleType: string implements HasLabel, HasColor, HasIcon
{
    case Truck = 'truck';
    case Van = 'van';
    case Motorcycle = 'motorcycle';
    case Pickup = 'pickup';

    public function getLabel(): string
    {
        return match ($this) {
            self::Truck => 'Truck',
            self::Van => 'Van',
            self::Motorcycle => 'Motorcycle',
            self::Pickup => 'Pickup',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Truck => 'primary',
            self::Van => 'info',
            self::Motorcycle => 'warning',
            self::Pickup => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Truck => 'heroicon-m-truck',
            self::Van => 'heroicon-m-cube',
            self::Motorcycle => 'heroicon-m-bolt',
            self::Pickup => 'heroicon-m-truck',
        };
    }
}

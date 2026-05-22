<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum DriverStatus: string implements HasLabel, HasColor, HasIcon
{
    case Available = 'available';
    case OnDelivery = 'on_delivery';
    case OffDuty = 'off_duty';

    public function getLabel(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::OnDelivery => 'On Delivery',
            self::OffDuty => 'Off Duty',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Available => 'success',
            self::OnDelivery => 'warning',
            self::OffDuty => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Available => 'heroicon-m-check-circle',
            self::OnDelivery => 'heroicon-m-truck',
            self::OffDuty => 'heroicon-m-moon',
        };
    }
}

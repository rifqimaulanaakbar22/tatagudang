<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ShipmentPriority: string implements HasLabel, HasColor, HasIcon
{
    case Normal = 'normal';
    case Urgent = 'urgent';
    case Express = 'express';

    public function getLabel(): string
    {
        return match ($this) {
            self::Normal => 'Normal',
            self::Urgent => 'Urgent',
            self::Express => 'Express',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Normal => 'gray',
            self::Urgent => 'warning',
            self::Express => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Normal => 'heroicon-m-minus',
            self::Urgent => 'heroicon-m-exclamation-triangle',
            self::Express => 'heroicon-m-bolt',
        };
    }
}

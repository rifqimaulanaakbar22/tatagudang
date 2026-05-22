<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel, HasColor, HasIcon
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Dispatcher = 'dispatcher';
    case Driver = 'driver';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Manager => 'Manager',
            self::Dispatcher => 'Dispatcher',
            self::Driver => 'Driver',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Manager => 'warning',
            self::Dispatcher => 'info',
            self::Driver => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Admin => 'heroicon-m-shield-check',
            self::Manager => 'heroicon-m-briefcase',
            self::Dispatcher => 'heroicon-m-paper-airplane',
            self::Driver => 'heroicon-m-truck',
        };
    }
}

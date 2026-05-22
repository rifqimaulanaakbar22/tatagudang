<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum DeliveryProofType: string implements HasLabel, HasColor, HasIcon
{
    case Signature = 'signature';
    case Photo = 'photo';

    public function getLabel(): string
    {
        return match ($this) {
            self::Signature => 'Signature',
            self::Photo => 'Photo',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Signature => 'info',
            self::Photo => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Signature => 'heroicon-m-pencil',
            self::Photo => 'heroicon-m-camera',
        };
    }
}

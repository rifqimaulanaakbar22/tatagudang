<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ShipmentStatus: string implements HasLabel, HasColor, HasIcon
{
    case Pending = 'pending';
    case Assigned = 'assigned';
    case PickedUp = 'picked_up';
    case InTransit = 'in_transit';
    case Arrived = 'arrived';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case Returned = 'returned';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Assigned => 'Assigned',
            self::PickedUp => 'Picked Up',
            self::InTransit => 'In Transit',
            self::Arrived => 'Arrived',
            self::Delivered => 'Delivered',
            self::Failed => 'Failed',
            self::Returned => 'Returned',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Assigned => 'info',
            self::PickedUp => 'primary',
            self::InTransit => 'warning',
            self::Arrived => 'success',
            self::Delivered => 'success',
            self::Failed => 'danger',
            self::Returned => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Pending => 'heroicon-m-clock',
            self::Assigned => 'heroicon-m-user-plus',
            self::PickedUp => 'heroicon-m-archive-box-arrow-down',
            self::InTransit => 'heroicon-m-truck',
            self::Arrived => 'heroicon-m-map-pin',
            self::Delivered => 'heroicon-m-check-circle',
            self::Failed => 'heroicon-m-x-circle',
            self::Returned => 'heroicon-m-arrow-uturn-left',
        };
    }

    /**
     * Get allowed next statuses for state machine transitions.
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Assigned, self::Returned],
            self::Assigned => [self::PickedUp, self::Pending],
            self::PickedUp => [self::InTransit],
            self::InTransit => [self::Arrived, self::Failed],
            self::Arrived => [self::Delivered, self::Failed],
            self::Delivered => [],
            self::Failed => [self::Returned, self::Pending],
            self::Returned => [self::Pending],
        };
    }

    public function canTransitionTo(self $newStatus): bool
    {
        return in_array($newStatus, $this->allowedTransitions());
    }
}

<?php

namespace App\Enums;

enum DistributionStatus: string
{
    case Preparing = 'preparing';
    case Ready = 'ready';
    case PickedUp = 'picked_up';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Received = 'received';
    case Returned = 'returned';

    public function label(): string
    {
        return match ($this) {
            self::Preparing => 'Persiapan',
            self::Ready => 'Siap Kirim',
            self::PickedUp => 'Diambil Petugas',
            self::InTransit => 'Dalam Perjalanan',
            self::Delivered => 'Terkirim',
            self::Received => 'Diterima',
            self::Returned => 'Dikembalikan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Preparing => 'bg-white/5 border-white/10 text-gray-400',
            self::Ready => 'bg-yellow-500/10 border-yellow-500/20 text-yellow-400',
            self::PickedUp, self::InTransit => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
            self::Delivered, self::Received => 'bg-green-500/10 border-green-500/20 text-green-400',
            self::Returned => 'bg-purple-500/10 border-purple-500/20 text-purple-400',
        };
    }

    /**
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Preparing => [self::Ready],
            self::Ready => [self::PickedUp],
            self::PickedUp => [self::InTransit, self::Delivered],
            self::InTransit => [self::Delivered],
            self::Delivered => [self::Received, self::Returned],
            self::Received => [self::Returned],
            self::Returned => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isCompleted(): bool
    {
        return in_array($this, [self::Received, self::Returned], true);
    }
}

<?php

namespace App\Enums;

enum RequestStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case StockCheck = 'stock_check';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Preparation = 'preparation';
    case ReadyForDistribution = 'ready_for_distribution';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Submitted => 'Diajukan',
            self::StockCheck => 'Pemeriksaan Stok',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Preparation => 'Persiapan',
            self::ReadyForDistribution => 'Siap Distribusi',
            self::Completed => 'Selesai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-white/5 border-white/10 text-gray-400',
            self::Submitted, self::StockCheck => 'bg-yellow-500/10 border-yellow-500/20 text-yellow-400',
            self::Approved, self::ReadyForDistribution, self::Completed => 'bg-green-500/10 border-green-500/20 text-green-400',
            self::Preparation => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
            self::Rejected => 'bg-red-500/10 border-red-500/20 text-red-400',
        };
    }

    /**
     * Explicit workflow transition map:
     * DRAFT -> SUBMITTED -> STOCK CHECK -> APPROVED / REJECTED -> PREPARATION -> READY FOR DISTRIBUTION -> COMPLETED
     *
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Draft => [self::Submitted],
            self::Submitted => [self::StockCheck, self::Approved, self::Rejected],
            self::StockCheck => [self::Approved, self::Rejected],
            self::Approved => [self::Preparation],
            self::Preparation => [self::ReadyForDistribution],
            self::ReadyForDistribution => [self::Completed],
            self::Rejected, self::Completed => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }
}

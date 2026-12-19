<?php

namespace App\Support;

use App\Models\User;
use App\Models\WealthEntry;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Totals and month-by-month net worth from a person's wealth entries.
 */
class WealthSummary
{
    /** @var Collection<int, WealthEntry> */
    public readonly Collection $entries;

    public function __construct(User $user)
    {
        $this->entries = $user->wealthEntries()->orderByDesc('recorded_on')->orderByDesc('id')->get();
    }

    public function total(string $type): float
    {
        return (float) $this->entries->where('type', $type)->sum('amount');
    }

    public function owned(): float
    {
        return $this->total('asset') + $this->total('savings') + $this->total('investment');
    }

    public function netWorth(?CarbonImmutable $upTo = null): float
    {
        return (float) $this->entries
            ->filter(fn (WealthEntry $entry) => $upTo === null || $entry->recorded_on->lessThanOrEqualTo($upTo))
            ->sum(fn (WealthEntry $entry) => WealthEntry::TYPES[$entry->type]['sign'] * (float) $entry->amount);
    }

    public function incomeBetween(CarbonImmutable $from, CarbonImmutable $to): float
    {
        return (float) $this->entries
            ->where('type', 'income')
            ->filter(fn (WealthEntry $entry) => $entry->recorded_on->betweenIncluded($from, $to))
            ->sum('amount');
    }

    /**
     * Net worth at the end of each of the last months, oldest first.
     *
     * @return list<array{label: string, net: float, income: float}>
     */
    public function history(int $months = 12): array
    {
        $history = [];
        $thisMonth = CarbonImmutable::today()->startOfMonth();

        for ($back = $months - 1; $back >= 0; $back--) {
            $month = $thisMonth->subMonths($back);
            $history[] = [
                'label' => $month->format('M'),
                'net' => $this->netWorth($month->endOfMonth()),
                'income' => $this->incomeBetween($month, $month->endOfMonth()),
            ];
        }

        return $history;
    }
}

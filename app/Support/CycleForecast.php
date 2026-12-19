<?php

namespace App\Support;

use App\Models\CycleLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Predicts periods and fertile days from a person's logged periods.
 * Until there are two periods to compare, it uses the lengths from her settings.
 */
class CycleForecast
{
    /** @var Collection<int, CycleLog> */
    public readonly Collection $logs;

    public readonly int $cycleLength;

    public readonly int $periodLength;

    public readonly ?CarbonImmutable $lastStart;

    private readonly CarbonImmutable $today;

    public function __construct(User $user, ?CarbonImmutable $today = null)
    {
        $this->today = $today ?? CarbonImmutable::today();
        $this->logs = $user->cycleLogs()->orderBy('started_on')->get();
        $this->cycleLength = $this->averageCycleLength($user->cycle_length);
        $this->periodLength = $this->averagePeriodLength($user->period_length);
        $last = $this->logs->last();
        $this->lastStart = $last ? CarbonImmutable::parse($last->started_on) : null;
    }

    public function hasData(): bool
    {
        return $this->lastStart !== null;
    }

    public function nextStart(): ?CarbonImmutable
    {
        return $this->lastStart?->addDays($this->cycleLength);
    }

    public function cycleDay(): ?int
    {
        return $this->lastStart ? (int) $this->lastStart->diffInDays($this->today) + 1 : null;
    }

    public function daysUntilNext(): ?int
    {
        $next = $this->nextStart();

        return $next ? (int) $this->today->diffInDays($next, false) : null;
    }

    public function ovulationDay(): ?CarbonImmutable
    {
        return $this->nextStart()?->subDays(14);
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}|null
     */
    public function fertileWindow(): ?array
    {
        $ovulation = $this->ovulationDay();

        return $ovulation ? [$ovulation->subDays(5), $ovulation->addDay()] : null;
    }

    public function phase(): ?string
    {
        $day = $this->cycleDay();

        if ($day === null) {
            return null;
        }

        if ($this->isLoggedPeriod($this->today)) {
            return 'Period';
        }

        if ($this->daysUntilNext() < 0) {
            return 'Period is late';
        }

        [$fertileStart, $fertileEnd] = $this->fertileWindow();

        if ($this->today->isSameDay($this->ovulationDay())) {
            return 'Ovulation day';
        }

        if ($this->today->betweenIncluded($fertileStart, $fertileEnd)) {
            return 'Fertile window';
        }

        return $this->today->lessThan($fertileStart) ? 'Follicular phase' : 'Luteal phase';
    }

    /**
     * What to mark on a calendar day: period, predicted, ovulation, fertile or null.
     */
    public function dayStatus(CarbonImmutable $date): ?string
    {
        if ($this->isLoggedPeriod($date)) {
            return 'period';
        }

        if (! $this->lastStart || $date->lessThanOrEqualTo($this->lastStart)) {
            return null;
        }

        // Project cycles forward from the last logged period.
        $cyclesAhead = intdiv((int) $this->lastStart->diffInDays($date), $this->cycleLength);
        $cycleStart = $this->lastStart->addDays($cyclesAhead * $this->cycleLength);

        if ($cyclesAhead > 0 && $date->lessThan($cycleStart->addDays($this->periodLength))) {
            return $date->lessThan($this->today) ? null : 'predicted';
        }

        $ovulation = $cycleStart->addDays($this->cycleLength - 14);

        if ($date->isSameDay($ovulation)) {
            return 'ovulation';
        }

        if ($date->betweenIncluded($ovulation->subDays(5), $ovulation->addDay())) {
            return 'fertile';
        }

        return null;
    }

    /**
     * The cycle length that followed each logged period, keyed by log id.
     *
     * @return array<int, int>
     */
    public function cycleLengths(): array
    {
        $lengths = [];
        $logs = $this->logs->values();

        foreach ($logs as $index => $log) {
            $next = $logs->get($index + 1);

            if ($next) {
                $lengths[$log->id] = (int) CarbonImmutable::parse($log->started_on)->diffInDays($next->started_on);
            }
        }

        return $lengths;
    }

    private function isLoggedPeriod(CarbonImmutable $date): bool
    {
        foreach ($this->logs as $log) {
            $start = CarbonImmutable::parse($log->started_on);
            $end = $log->ended_on
                ? CarbonImmutable::parse($log->ended_on)
                : $start->addDays($this->periodLength - 1);

            if ($date->betweenIncluded($start, $end)) {
                return true;
            }
        }

        return false;
    }

    private function averageCycleLength(int $fallback): int
    {
        // Ignore gaps that are clearly missed logs rather than real cycles.
        $lengths = collect($this->cycleLengths())->filter(fn (int $days) => $days >= 15 && $days <= 60)->take(-6);

        return $lengths->isNotEmpty() ? (int) round($lengths->avg()) : $fallback;
    }

    private function averagePeriodLength(int $fallback): int
    {
        $lengths = $this->logs
            ->filter(fn (CycleLog $log) => $log->ended_on)
            ->map(fn (CycleLog $log) => (int) CarbonImmutable::parse($log->started_on)->diffInDays($log->ended_on) + 1)
            ->filter(fn (int $days) => $days >= 1 && $days <= 14)
            ->take(-6);

        return $lengths->isNotEmpty() ? (int) round($lengths->avg()) : $fallback;
    }
}

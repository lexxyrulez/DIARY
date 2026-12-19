<?php

namespace App\Http\Controllers;

use App\Models\CycleLog;
use App\Models\Note;
use App\Support\CycleForecast;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CycleController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->month($request->query('month'));
        $forecast = new CycleForecast($request->user());

        return view('cycle.index', [
            'forecast' => $forecast,
            'month' => $month,
            'calendar' => $this->calendar($month, $forecast),
            'lengths' => $forecast->cycleLengths(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->cycleLogs()->create($this->validated($request));

        return redirect()->route('cycle.index')->with('status', 'Period logged. Your predictions are updated. 🌸');
    }

    public function edit(CycleLog $cycleLog): View
    {
        $this->ensureOwns($cycleLog);

        return view('cycle.edit', ['log' => $cycleLog]);
    }

    public function update(Request $request, CycleLog $cycleLog): RedirectResponse
    {
        $this->ensureOwns($cycleLog);
        $cycleLog->update($this->validated($request, $cycleLog));

        return redirect()->route('cycle.index')->with('status', 'Period updated.');
    }

    public function destroy(CycleLog $cycleLog): RedirectResponse
    {
        $this->ensureOwns($cycleLog);
        $cycleLog->delete();

        return redirect()->route('cycle.index')->with('status', 'Period deleted.');
    }

    public function settings(Request $request): RedirectResponse
    {
        $request->user()->update($request->validate([
            'cycle_length' => ['required', 'integer', 'between:15,60'],
            'period_length' => ['required', 'integer', 'between:1,14'],
        ]));

        return redirect()->route('cycle.index')->with('status', 'Cycle settings saved.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?CycleLog $existing = null): array
    {
        $validated = $request->validate([
            'started_on' => ['required', 'date', 'before_or_equal:today'],
            'ended_on' => ['nullable', 'date', 'after_or_equal:started_on'],
            'flow' => ['required', Rule::in(array_keys(CycleLog::FLOWS))],
            'symptoms' => ['nullable', 'array'],
            'symptoms.*' => [Rule::in(array_keys(CycleLog::SYMPTOMS))],
            'mood' => ['nullable', Rule::in(array_keys(Note::MOODS))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'started_on.before_or_equal' => 'The start date cannot be in the future.',
        ]);

        $alreadyLogged = $request->user()->cycleLogs()
            ->whereDate('started_on', $validated['started_on'])
            ->when($existing, fn ($query) => $query->whereKeyNot($existing->id))
            ->exists();

        if ($alreadyLogged) {
            throw ValidationException::withMessages(['started_on' => 'You already logged a period starting that day.']);
        }

        return [...$validated, 'symptoms' => array_values($validated['symptoms'] ?? [])];
    }

    private function month(mixed $value): CarbonImmutable
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', $value)) {
            return CarbonImmutable::createFromFormat('!Y-m', $value)->startOfMonth();
        }

        return CarbonImmutable::today()->startOfMonth();
    }

    /**
     * Weeks of the month, Monday first, each day with what to mark on it.
     *
     * @return list<list<array{date: CarbonImmutable, inMonth: bool, status: ?string}>>
     */
    private function calendar(CarbonImmutable $month, CycleForecast $forecast): array
    {
        $day = $month->startOfWeek(CarbonImmutable::MONDAY);
        $end = $month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $weeks = [];

        while ($day->lessThanOrEqualTo($end)) {
            $week = [];

            for ($i = 0; $i < 7; $i++) {
                $week[] = ['date' => $day, 'inMonth' => $day->month === $month->month, 'status' => $forecast->dayStatus($day)];
                $day = $day->addDay();
            }

            $weeks[] = $week;
        }

        return $weeks;
    }
}
